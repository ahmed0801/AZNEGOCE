<?php

namespace App\Services\Negobot;

use Illuminate\Support\Str;

/**
 * Réponses de l'assistant du portail SANS appeler l'IA : références de pièces, commandes, devis, factures, solde, contact.
 * C'est ce qui fait que la grande majorité des questions clients ne consomme AUCUN crédit gratuit.
 * Renvoie null quand la question demande vraiment de la compréhension (alors seulement, l'IA prend le relais).
 */
class PortalBotQuick
{
    private $d;

    public function __construct(PortalBotData $d) { $this->d = $d; }

    private function n($s) { return trim(preg_replace('/\s+/', ' ', preg_replace('/[^a-z0-9\/.\- ]+/', ' ', mb_strtolower(Str::ascii((string) $s))))); }
    private function eur($v) { return number_format((float) $v, 2, ',', ' ') . ' €'; }
    private function link($label, $url) { return '[' . $label . '](' . $url . ')'; }
    private function url($name, $params = []) { return route($name, $params, false); }

    public function chips()
    {
        $c = ['Chercher une pièce', 'Mes commandes', 'Mes devis'];
        if ($this->d->finance()) $c[] = 'Mon solde';
        $c[] = 'Contact';
        return $c;
    }

    public function handle($message)
    {
        $raw = trim((string) $message);
        $q = $this->n($raw);
        if ($q === '') return null;
        $w = count(explode(' ', $q));
        $first = trim(explode(' ', (string) $this->d->user->name)[0]);
        $how = preg_match('/\b(comment|pourquoi)\b/', $q) === 1;   // « comment … » demande une explication : l'IA

        if ($w <= 3 && preg_match('/^(bonjour|bonsoir|salut|hello|coucou|salam|slt)\b/', $q)) {
            return $this->out("Bonjour" . ($first !== '' ? " $first" : '') . " ! Donnez-moi une **référence** ou le nom d'une pièce, ou demandez l'état de vos commandes" . ($this->d->finance() ? ', de vos factures ou de votre solde' : '') . '.');
        }
        if ($w <= 4 && preg_match('/^(merci|thanks|ok merci|super merci|parfait|top|genial)\b/', $q)) return $this->out("Avec plaisir ! N'hésitez pas si vous avez besoin d'autre chose.");
        if ($w <= 5 && preg_match('/^(aide|help|que peux|que sais|comment (ca )?marche|vous pouvez)/', $q)) {
            return $this->out("Je peux :\n- **chercher une pièce** (référence, code-barres ou nom) avec son stock, votre prix et les équivalents ;\n- vous dire où en sont **vos commandes et vos devis** ;\n" . ($this->d->finance() ? "- vous donner votre **solde** et vos **factures** ;\n" : '') . "- vous donner nos **coordonnées**.\nPour une compatibilité véhicule précise, indiquez la plaque ou le VIN dans une " . $this->link('demande de devis', $this->url('portal.quote.new')) . '.');
        }
        if ($w <= 7 && preg_match('/(horaire|ouvert|ferme|adresse|telephone|\btel\b|appeler|contact|whatsapp|joindre|mail)/', $q)) return $this->contact();

        if (!$how && $w <= 14 && preg_match('/(devis)/', $q) && preg_match('/(demander|nouveau|nouvelle|faire|creer|envoyer|veux|voudrais|besoin)/', $q)) {
            return $this->out("Pour une pièce introuvable, une compatibilité ou un prix : " . $this->link('Nouvelle demande de devis', $this->url('portal.quote.new')) . ' (vous pouvez indiquer la plaque ou le VIN et joindre des photos).');
        }
        if (!$how && $w <= 14 && preg_match('/\bdevis\b/', $q)) return $this->quotes();
        if (!$how && $w <= 14 && preg_match('/(commande|suivi|ou en est|livraison|colis)/', $q) && !preg_match('/(passer|faire une|nouvelle|annuler|modifier)/', $q) && !preg_match('/bon(s)? de livraison/', $q)) return $this->orders();
        if (!$how && $w <= 14 && preg_match('/(bon(s)? de livraison|\bbl\b)/', $q)) return $this->finOnly(function () { return $this->deliveryNotes(); });
        if (!$how && $w <= 14 && preg_match('/facture/', $q)) return $this->finOnly(function () use ($q) { return $this->invoices(preg_match('/(impaye|non pay|a payer|retard)/', $q) === 1); });
        if (!$how && $w <= 14 && preg_match('/(solde|impaye|reste a payer|je dois|combien (je|jai)|echeance|situation|compte)/', $q)) return $this->finOnly(function () { return $this->account(); });

        // chercher une pièce
        $cand = trim(preg_replace('/^(ref(erence)?|avez[ -]vous|vous avez|tu as|stock|prix|dispo(nibilite)?( de)?|il vous reste|cherche|je cherche|je voudrais|j ai besoin d(e|un|une)?)\s*:?\s*/', '', $q));
        if ($cand === '' || $cand === 'chercher une piece') return $this->out("Donnez-moi la **référence** (ou le code-barres) de la pièce, ou son nom, par exemple « plaquettes avant clio 4 ».");
        if ($w <= 6 && strlen($cand) <= 40 && !preg_match('/(compatib|convient|\bmonte|\bvin\b|\bplaque\b|diagnostic|pourquoi|comment|quel|quand|combien)/', $q) && preg_match('/^[a-z0-9][a-z0-9 .\-\/]{1,39}$/', $cand)) {
            $hasDigit = preg_match('/\d/', $cand) === 1;
            if ($hasDigit || count(explode(' ', $cand)) <= 3) {
                $r = $this->d->search($cand);
                if ($r['rows']) return $this->partsAnswer($raw, $cand, $r);
                if ($hasDigit) return $this->out("Je ne trouve aucune pièce pour « " . $cand . " ». Vérifiez la référence, ou " . $this->link('faites une demande de devis', $this->url('portal.quote.new', ['ref' => mb_strtoupper($cand)])) . " : nous la rechercherons pour vous.");
            }
        }
        return null;   // question libre -> l'IA
    }

    // ───────────────────────── réponses ─────────────────────────

    private function out($text, $cards = [])
    {
        return ['answer' => $text, 'cards' => $cards, 'chips' => $cards ? [] : $this->chips(), 'via' => 'quick'];
    }

    private function finOnly(callable $f)
    {
        if (!$this->d->finance()) return $this->out("Votre situation financière n'est pas activée sur ce compte. " . $this->contactLine());
        return $f();
    }

    private function contactLine()
    {
        $sh = $this->d->shop(); $b = [];
        if (!empty($sh['telephone'])) $b[] = '📞 ' . $sh['telephone'];
        if (!empty($sh['email'])) $b[] = '✉️ ' . $sh['email'];
        return $b ? 'Contactez-nous : ' . implode(' · ', $b) . '.' : 'Contactez-nous.';
    }

    private function contact()
    {
        $sh = $this->d->shop(); $l = ["**" . (isset($sh['nom']) ? $sh['nom'] : 'Notre équipe') . "**"];
        if (!empty($sh['telephone'])) $l[] = '📞 ' . $sh['telephone'];
        if (!empty($sh['whatsapp'])) $l[] = '💬 WhatsApp : ' . $sh['whatsapp'];
        if (!empty($sh['email'])) $l[] = '✉️ ' . $sh['email'];
        if (!empty($sh['adresse'])) $l[] = '📍 ' . $sh['adresse'];
        if (!empty($sh['horaires'])) $l[] = '🕘 ' . $sh['horaires'];
        return $this->out(implode("\n", $l));
    }

    private function partsAnswer($raw, $cand, array $r)
    {
        $rows = $r['rows']; $n = count($rows);
        $l = [($n === 1 ? 'Voici la pièce trouvée' : "Voici **$n pièces**" . ($r['more'] ? ' parmi les plus pertinentes' : '')) . ' pour « ' . mb_strtoupper($cand) . ' » :'];
        $cards = $rows;
        if ($r['alts']) {
            $l[] = '⚠️ **' . $rows[0]['code'] . '** est en rupture : voici ses **équivalents en stock**.';
            $cards = array_merge($rows, $r['alts']);
        } elseif ($rows[0]['stock']['state'] === 'out') {
            $l[] = '⚠️ **' . $rows[0]['code'] . '** est en rupture. ' . $this->link('Demander un devis / une alternative', $this->url('portal.quote.new', ['ref' => $rows[0]['code'], 'name' => $rows[0]['name']])) . '.';
        }
        if (!$this->d->prices()) $l[] = 'Les prix sont communiqués sur demande.';
        $this->d->addCards($cards, 6);
        return ['answer' => implode("\n", $l), 'cards' => $this->d->cards, 'chips' => [], 'via' => 'quick'];
    }

    private function orders()
    {
        $o = $this->d->orders(5);
        if (!$o) return $this->out("Vous n'avez pas encore passé de commande sur le portail. " . $this->link('Ouvrir le catalogue', $this->url('portal.catalog')));
        $l = ['**Vos dernières commandes :**'];
        foreach ($o as $x) $l[] = '- ' . $this->link($x['numero'] ?: ('#' . $x['id']), $this->url('portal.order', ['order' => $x['id']])) . ' · ' . $x['date'] . ' · **' . $x['statut'] . '**' . (isset($x['total_ttc']) ? ' · ' . $this->eur($x['total_ttc']) . ' TTC' : '');
        $l[] = '';
        $l[] = $this->link('Toutes mes commandes', $this->url('portal.orders'));
        return $this->out(implode("\n", $l));
    }

    private function quotes()
    {
        $o = $this->d->quotes(5);
        if (!$o) return $this->out("Aucune demande de devis pour le moment. " . $this->link('Faire une demande', $this->url('portal.quote.new')));
        $l = ['**Vos derniers devis :**'];
        foreach ($o as $x) $l[] = '- ' . $this->link($x['numero'] ?: ('#' . $x['id']), $this->url('portal.quote', ['id' => $x['id']])) . ' · ' . $x['date'] . ' · **' . $x['statut'] . '**' . (isset($x['total_ttc']) ? ' · ' . $this->eur($x['total_ttc']) . ' TTC' : '');
        $l[] = '';
        $l[] = $this->link('Tous mes devis', $this->url('portal.quotes'));
        return $this->out(implode("\n", $l));
    }

    private function account()
    {
        $b = $this->d->balance();
        $l = ['**Votre compte**', '- Solde : **' . $this->eur($b['solde']) . '**',
              '- Factures impayées : ' . $b['factures_impayees'] . ' pour **' . $this->eur($b['montant_impaye_ttc']) . ' TTC**' . ($b['factures_en_retard'] ? ' (dont **' . $this->eur($b['dont_en_retard_ttc']) . '** en retard, ' . $b['factures_en_retard'] . ' facture' . ($b['factures_en_retard'] > 1 ? 's' : '') . ')' : '')];
        if ($b['bl_non_factures']) $l[] = '- ' . $b['bl_non_factures'] . ' bon' . ($b['bl_non_factures'] > 1 ? 's' : '') . ' de livraison non facturé' . ($b['bl_non_factures'] > 1 ? 's' : '') . ' : ' . $this->eur($b['bl_non_factures_ttc']) . ' TTC';
        $l[] = '';
        $l[] = $this->link('Voir mon compte', $this->url('portal.account'));
        return $this->out(implode("\n", $l));
    }

    private function invoices($unpaid)
    {
        $o = $this->d->invoices($unpaid, 6);
        if (!$o) return $this->out($unpaid ? 'Aucune facture impayée. 👍' : 'Aucune facture pour le moment.');
        $l = [$unpaid ? '**Vos factures impayées :**' : '**Vos dernières factures :**'];
        foreach ($o as $x) $l[] = '- ' . $x['numero'] . ' · ' . $x['date'] . ' · ' . $this->eur($x['total_ttc']) . ' TTC · ' . ($x['reglee'] ? '✅ réglée' : '**reste ' . $this->eur($x['reste_a_payer']) . '**' . ($x['en_retard'] ? ' · ⚠️ échue le ' . $x['echeance'] : ($x['echeance'] ? ' · échéance ' . $x['echeance'] : '')));
        $l[] = '';
        $l[] = $this->link('Toutes mes factures', $this->url('portal.account.invoices'));
        return $this->out(implode("\n", $l));
    }

    private function deliveryNotes()
    {
        $o = $this->d->deliveryNotes(6);
        if (!$o) return $this->out('Aucun bon de livraison pour le moment.');
        $l = ['**Vos derniers bons de livraison :**'];
        foreach ($o as $x) $l[] = '- ' . $x['numero'] . ' · ' . $x['date'] . ' · ' . $this->eur($x['total_ttc']) . ' TTC · ' . ($x['facture'] ? 'facturé' : 'non facturé');
        $l[] = '';
        $l[] = $this->link('Tous mes bons de livraison', $this->url('portal.account.dns'));
        return $this->out(implode("\n", $l));
    }
}
