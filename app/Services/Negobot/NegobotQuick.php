<?php

namespace App\Services\Negobot;

use App\Services\CounterService;
use App\Services\EquivalentService;
use App\Services\RadarService;
use Illuminate\Support\Facades\Cache;

/**
 * Commandes rapides « / » : réponses instantanées lues directement dans l'ERP, SANS appel à l'IA
 * (zéro quota gratuit consommé, résultat immédiat). Mêmes droits que NEGOBOT (NegobotTools).
 */
class NegobotQuick
{
    private $tools;
    private $role;

    public function __construct($role)
    {
        $this->role = (string) $role;
        $this->tools = new NegobotTools($role);
    }

    private function finance() { return in_array($this->role, ['admin', 'master', 'comptable'], true); }
    private function customers() { return !in_array($this->role, ['preparateur', 'livreur'], true); }

    /** Liste affichée dans la palette « / » (selon le rôle). */
    public function commands()
    {
        $c = [
            ['cmd' => '/briefing', 'desc' => "Le point du jour : alertes, documents récents" . ($this->finance() ? ', impayés, CA' : '')],
            ['cmd' => '/alertes', 'desc' => 'Articles sous le seuil de stock (ou /alertes rupture)'],
            ['cmd' => '/info ', 'desc' => 'Tout sur un nom ou une référence (marque, fournisseur, article, client) : /info NISSENS'],
            ['cmd' => '/stock ', 'desc' => 'Chercher un article : /stock plaquette clio'],
            ['cmd' => '/article ', 'desc' => 'Fiche complète d\'un article : /article CODE'],
            ['cmd' => '/comptoir ', 'desc' => 'Mode comptoir : stock, équivalents, à proposer avec (/comptoir CODE @CLIENT)'],
            ['cmd' => '/equivalent ', 'desc' => 'Équivalents d\'un article : /equivalent CODE'],
        ];
        if ($this->customers()) { $c[] = ['cmd' => '/client ', 'desc' => 'Chercher un client : /client nom ou code']; $c[] = ['cmd' => '/devis', 'desc' => 'Derniers devis']; }
        $c[] = ['cmd' => '/commandes', 'desc' => 'Dernières commandes de vente'];
        $c[] = ['cmd' => '/bl', 'desc' => 'Derniers bons de livraison'];
        if ($this->customers()) $c[] = ['cmd' => '/factures', 'desc' => 'Dernières factures de vente'];
        if ($this->finance()) { $c[] = ['cmd' => '/impayes', 'desc' => 'Factures non réglées, échues en premier']; $c[] = ['cmd' => '/ca', 'desc' => 'Chiffre d\'affaires : /ca jour | mois | annee']; }
        if ($this->finance() || $this->role === 'preparateur') $c[] = ['cmd' => '/reappro', 'desc' => 'Articles à recommander'];
        if (\App\Services\RadarService::sectionsFor($this->role)) $c[] = ['cmd' => '/radar', 'desc' => 'Points d\'attention : relances, ruptures, devis, impayés…'];
        $c[] = ['cmd' => '/aide', 'desc' => 'Toutes les commandes'];
        return $c;
    }

    /** Renvoie le texte Markdown, ou null si ce n'est pas une commande reconnue. */
    public function run($input)
    {
        $input = trim((string) $input);
        if ($input === '' || $input[0] !== '/') return null;
        $parts = preg_split('/\s+/u', $input, 2);
        $cmd = mb_strtolower(ltrim($parts[0], '/'));
        $arg = isset($parts[1]) ? trim($parts[1]) : '';
        $cmd = strtr($cmd, ['é' => 'e', 'è' => 'e']);
        switch ($cmd) {
            case 'aide': case 'help': case '?': return $this->help();
            case 'briefing': case 'point': return $this->briefing();
            case 'alertes': case 'alerte': return $this->alerts($arg);
            case 'info': case 'chercher': case 'cherche': return $this->info($arg);
            case 'stock': case 'articles': case 'recherche': return $this->searchArticles($arg);
            case 'article': case 'ref': return $this->article($arg);
            case 'client': case 'clients': return $this->client($arg);
            case 'devis': return $this->docs('devis', $arg, 'Derniers devis');
            case 'commandes': case 'commande': return $this->docs('commande', $arg, 'Dernières commandes de vente');
            case 'bl': return $this->docs('bl', $arg, 'Derniers bons de livraison');
            case 'factures': case 'facture': return $this->docs('facture', $arg, 'Dernières factures de vente');
            case 'impayes': case 'impaye': return $this->unpaid();
            case 'ca': return $this->ca($arg);
            case 'reappro': case 'recommander': return $this->reorder();
            case 'comptoir': case 'c': return (new CounterService($this->role))->run($arg);
            case 'equivalent': case 'equivalents': case 'eq': return $this->equivalents($arg);
            case 'radar': return $this->radar();
        }
        return null;
    }

    // ─────────── formatage ───────────
    private function err($r) { return isset($r['error']) ? "⚠️ " . $r['error'] : null; }
    private function cell($v)
    {
        if ($v === null || $v === '') return '–';
        if (is_bool($v)) return $v ? 'oui' : 'non';
        if (is_float($v) || is_int($v)) return floor($v) == $v ? number_format($v, 0, ',', ' ') : number_format($v, 2, ',', ' ');
        return trim(str_replace(['|', "\n", "\r"], ['/', ' ', ' '], (string) $v));
    }
    private function head($k)
    {
        static $m = ['numdoc' => 'N° document', 'designation' => 'Désignation', 'echeance' => 'Échéance', 'prix_vente_ht' => 'Prix vente HT', 'total_ht' => 'Total HT', 'total_ttc' => 'Total TTC', 'ca_ht' => 'CA HT',
            'bl' => 'BL', 'seuil_min' => 'Seuil min', 'quantite' => 'Quantité', 'quantite_suggeree' => 'À commander', 'jours_de_retard' => 'Jours de retard', 'stock_total' => 'Stock total', 'moyenne_mensuelle' => 'Moy. mensuelle',
            'stock_actuel' => 'Stock', 'tel' => 'Tél.', 'bloque' => 'Bloqué', 'periode' => 'Période', 'cout_net_unitaire' => 'Coût net', 'nb_lignes' => 'Lignes', 'statut' => 'Statut'];
        if (isset($m[$k])) return $m[$k];
        $k = str_replace('_', ' ', $k); return mb_strtoupper(mb_substr($k, 0, 1)) . mb_substr($k, 1); }
    private function table(array $rows, array $only = null)
    {
        if (!$rows) return '';
        $cols = $only ?: array_keys($rows[0]);
        $o = '| ' . implode(' | ', array_map([$this, 'head'], $cols)) . " |\n|" . str_repeat(' --- |', count($cols)) . "\n";
        foreach ($rows as $r) { $line = []; foreach ($cols as $c) $line[] = $this->cell(isset($r[$c]) ? $r[$c] : null); $o .= '| ' . implode(' | ', $line) . " |\n"; }
        return $o;
    }
    private function kv(array $a, array $keys)
    {
        $o = '';
        foreach ($keys as $k => $label) if (isset($a[$k]) && $a[$k] !== null && !is_array($a[$k])) $o .= "- **$label** : " . $this->cell($a[$k]) . "\n";
        return $o;
    }

    // ─────────── commandes ───────────
    private function help()
    {
        $o = "### Commandes rapides\nRéponses **instantanées**, sans IA. Pour tout le reste, écrivez simplement votre question.\n\n";
        foreach ($this->commands() as $c) $o .= '- `' . trim($c['cmd']) . '` — ' . $c['desc'] . "\n";
        return $o;
    }

    private function briefing()
    {
        $o = '### Le point du jour — ' . date('d/m/Y H:i') . "\n";
        $sa = $this->tools->run('stock_alerts', ['kind' => 'low', 'limit' => 5]);
        if (!isset($sa['error'])) {
            $so = $this->tools->run('stock_alerts', ['kind' => 'out', 'limit' => 1]);
            $o .= "\n**Stock** : " . (int) $sa['total'] . ' article(s) sous le seuil' . (isset($so['total']) ? ', dont ' . (int) $so['total'] . ' en rupture' : '') . ".\n";
            if (!empty($sa['articles'])) $o .= $this->table($sa['articles'], ['code', 'designation', 'magasin', 'stock', 'seuil_min']);
        }
        if ($this->finance()) {
            $u = $this->tools->run('unpaid_invoices', ['overdue_only' => true, 'limit' => 5]);
            if (!isset($u['error'])) {
                $o .= "\n**Impayés en retard** : " . (int) $u['nombre'] . ' facture(s), ' . $this->cell($u['total_ttc_du']) . " € TTC.\n";
                if (!empty($u['factures'])) $o .= $this->table($u['factures'], ['numdoc', 'client', 'echeance', 'jours_de_retard', 'total_ttc']);
            }
            $ca = $this->tools->run('sales_stats', ['group_by' => 'total']);
            if (!isset($ca['error'])) { $o .= "\n**Ventes du mois** :\n" . $this->kv($ca, ['periode' => 'Période', 'nombre_bl' => 'BL', 'ca_ht' => 'CA HT', 'retours_ht' => 'Retours HT', 'ca_net_ht' => 'CA net HT']); }
        }
        foreach ([['bl', 'Derniers BL'], ['commande', 'Dernières commandes'], ['devis', 'Derniers devis']] as $d) {
            if ($d[0] === 'devis' && !$this->customers()) continue;
            $r = $this->tools->run('list_documents', ['type' => $d[0], 'limit' => 3]);
            if (!isset($r['error']) && !empty($r['documents'])) $o .= "\n**{$d[1]}**\n" . $this->table($r['documents']);
        }
        return $o . "\nPosez-moi une question pour creuser un point, ou tapez `/aide`.";
    }

    private function alerts($arg)
    {
        $k = stripos($arg, 'rupt') === 0 || stripos($arg, 'out') === 0 ? 'out' : (stripos($arg, 'neg') === 0 ? 'negative' : 'low');
        $r = $this->tools->run('stock_alerts', ['kind' => $k, 'limit' => 30]);
        if ($e = $this->err($r)) return $e;
        $t = ['low' => 'sous le seuil minimum', 'out' => 'en rupture (seuil défini)', 'negative' => 'à stock négatif'][$k];
        if (empty($r['articles'])) return "✅ Aucun article $t.";
        return "### Articles $t — " . (int) $r['total'] . ((int) $r['total'] > count($r['articles']) ? ' (30 premiers)' : '') . "\n" . $this->table($r['articles']);
    }

    /** /info X : marques, fournisseurs, articles et clients en une réponse, SANS appel au modèle (aucun quota consommé). */
    private function info($arg)
    {
        if (mb_strlen($arg) < 2) return "Indiquez un nom ou une référence : `/info NISSENS`, `/info 111-02-2227`.";
        $r = $this->tools->run('lookup', ['query' => $arg]);
        if ($e = $this->err($r)) return $e;
        $o = "### « $arg » dans l'ERP\n"; $found = false;
        if (!empty($r['marques'])) { $found = true; $o .= "\n**Marque**\n" . $this->table(array_map(function ($m) { return ['marque' => $m['marque'], 'articles' => $m['articles'], 'actifs' => $m['articles_actifs'], 'en stock' => $m['articles_en_stock'], 'stock total' => $m['stock_total'], 'familles' => implode(', ', $m['familles_principales'])]; }, $r['marques'])); }
        if (!empty($r['fournisseurs'])) { $found = true; $o .= "\n**Fournisseur**\n" . $this->table(array_map(function ($f) { return array_diff_key($f, ['solde' => 1]) + (isset($f['solde']) ? ['solde' => $f['solde']] : []); }, $r['fournisseurs'])); }
        if (!empty($r['articles'])) { $found = true; $o .= "\n**Articles** (" . count($r['articles']) . " premiers)\n" . $this->table($r['articles'], ['code', 'designation', 'marque', 'fournisseur', 'prix_vente_ht', 'stock_total']) . "\nTous les articles : `/stock $arg` · détail : `/article CODE`\n"; }
        if (!empty($r['clients'])) { $found = true; $o .= "\n**Clients**\n" . $this->table($r['clients'], ['code', 'nom', 'ville', 'tel', 'solde']); }
        if (!$found) return "Rien dans l'ERP pour « $arg ». Demandez-moi en langage naturel (ex. « cherche « $arg » sur le web ») pour élargir la recherche.";
        return $o;
    }

    private function searchArticles($arg)
    {
        if ($arg === '') return "Précisez un mot-clé : `/stock plaquette clio`, `/stock 04465`.";
        $r = $this->tools->run('search_articles', ['query' => $arg, 'limit' => 15]);
        if ($e = $this->err($r)) return $e;
        if (empty($r['articles'])) return "Aucun article pour « $arg ». Essayez moins de mots ou une partie du code.";
        return "### Articles : « $arg »\n" . $this->table($r['articles']) . "\nDétail : `/article CODE`";
    }

    private function article($arg)
    {
        if ($arg === '') return "Indiquez le code : `/article CODE`.";
        $r = $this->tools->run('get_article', ['code' => $arg]);
        if (isset($r['error'])) return $this->searchArticles($arg);   // code inexact : on bascule sur la recherche
        $o = '### ' . $this->cell(isset($r['code']) ? $r['code'] : $arg) . ' — ' . $this->cell(isset($r['designation']) ? $r['designation'] : (isset($r['name']) ? $r['name'] : '')) . "\n";
        $o .= $this->kv($r, ['marque' => 'Marque', 'famille' => 'Famille', 'prix_vente_ht' => 'Prix de vente HT', 'stock_total' => 'Stock total', 'emplacement' => 'Emplacement', 'seuil_min' => 'Seuil min', 'code_barres' => 'Code-barres', 'ref_tecdoc' => 'Réf. TecDoc']);
        if (!empty($r['achat']) && is_array($r['achat'])) $o .= $this->kv($r['achat'], ['cout_net' => 'Coût net', 'marge_pct_sur_vente' => 'Marge % sur vente']);
        foreach (['stock_par_magasin' => 'Stock par magasin', 'equivalents' => 'Équivalents', 'ventes_12_mois' => 'Ventes (12 mois)', 'derniers_mouvements' => 'Derniers mouvements'] as $k => $t)
            if (!empty($r[$k]) && is_array($r[$k])) $o .= "\n**$t**\n" . $this->table(array_slice($r[$k], 0, $k === 'derniers_mouvements' ? 6 : 12));
        return $o;
    }

    private function client($arg)
    {
        if (!$this->customers()) return "⚠️ Cette information n'est pas accessible avec votre profil.";
        if ($arg === '') return "Précisez un nom ou un code : `/client dupont`.";
        $r = $this->tools->run('search_customers', ['query' => $arg, 'limit' => 10]);
        if ($e = $this->err($r)) return $e;
        $cl = isset($r['clients']) ? $r['clients'] : [];
        if (!$cl) return "Aucun client pour « $arg ».";
        if (count($cl) > 1) return "### Clients : « $arg »\n" . $this->table($cl) . "\nDétail : `/client CODE`";
        $f = $this->tools->run('get_customer', ['code' => $cl[0]['code']]);
        if (isset($f['error'])) return $this->table($cl);
        $o = '### ' . $cl[0]['code'] . ' — ' . $cl[0]['nom'] . "\n" . $this->table($cl, ['ville', 'tel', 'type', 'solde', 'plafond', 'bloque']);
        foreach (['derniers_bl' => 'Derniers BL', 'dernieres_factures' => 'Dernières factures', 'top_articles_12_mois' => 'Top articles (12 mois)'] as $k => $t)
            if (!empty($f[$k]) && is_array($f[$k])) $o .= "\n**$t**\n" . $this->table(array_slice($f[$k], 0, 5));
        return $o;
    }

    private function docs($type, $arg, $title)
    {
        $a = ['type' => $type, 'limit' => 12];
        if ($arg !== '' && preg_match('/^[A-Za-z]{1,4}\d{3,}$/', $arg)) $a['party_code'] = $arg;
        $r = $this->tools->run('list_documents', $a);
        if ($e = $this->err($r)) return $e;
        if (empty($r['documents'])) return 'Aucun document trouvé.';
        return "### $title" . (isset($a['party_code']) ? ' — ' . $a['party_code'] : '') . "\n" . $this->table($r['documents']) . "\nDétail : demandez-moi « détail du document NUMERO ».";
    }

    private function unpaid()
    {
        $r = $this->tools->run('unpaid_invoices', ['limit' => 25]);
        if ($e = $this->err($r)) return $e;
        $o = "### Factures non réglées — " . (int) $r['nombre'] . ' pour ' . $this->cell($r['total_ttc_du']) . " € TTC\n";
        return $o . (!empty($r['factures']) ? $this->table($r['factures']) : '') . "\n_" . (isset($r['note']) ? $r['note'] : '') . '_';
    }

    private function ca($arg)
    {
        $arg = mb_strtolower($arg);
        $from = date('Y-m-01'); $to = date('Y-m-d'); $t = 'ce mois';
        if (strpos($arg, 'jour') === 0 || strpos($arg, 'aujourd') === 0) { $from = $to; $t = "aujourd'hui"; }
        elseif (strpos($arg, 'an') === 0) { $from = date('Y-01-01'); $t = 'cette année'; }
        $r = $this->tools->run('sales_stats', ['from' => $from, 'to' => $to, 'group_by' => 'customer', 'limit' => 10]);
        if ($e = $this->err($r)) return $e;
        $tot = $this->tools->run('sales_stats', ['from' => $from, 'to' => $to, 'group_by' => 'total']);
        $o = "### Chiffre d'affaires — $t\n";
        if (!isset($tot['error'])) $o .= $this->kv($tot, ['nombre_bl' => 'BL', 'ca_ht' => 'CA HT', 'retours_ht' => 'Retours HT', 'ca_net_ht' => 'CA net HT']);
        if (!empty($r['lignes'])) $o .= "\n**Top clients**\n" . $this->table($r['lignes']);
        return $o;
    }

    private function reorder()
    {
        $r = $this->tools->run('reorder_suggestions', ['limit' => 25]);
        if ($e = $this->err($r)) return $e;
        $rows = isset($r['articles']) ? $r['articles'] : [];
        if (!$rows) return '✅ Rien à recommander pour le moment.';
        return "### À recommander\n" . $this->table($rows) . "\n_" . (isset($r['note']) ? $r['note'] : '') . '_';
    }

    private function equivalents($arg)
    {
        if ($arg === '') return "Indiquez le code : `/equivalent CODE`.";
        $svc = new EquivalentService(); $it = $svc->find($arg);
        if (!$it) return $this->searchArticles($arg);
        $eq = $svc->listFor($it->code);
        if (!$eq) return "Aucun équivalent enregistré pour **" . $it->code . "**. Ajoutez-en sur `/equivalents?code=" . $it->code . "`.";
        $rows = array_map(function ($e) { return ['code' => $e['code'], 'designation' => $e['name'], 'marque' => $e['brand'], 'stock' => $e['stock'], 'prix_vente_ht' => $this->role === 'preparateur' ? null : $e['price']]; }, array_slice($eq, 0, 12));
        if ($this->role === 'preparateur') return "### Équivalents de " . $it->code . "\n" . $this->table($rows, ['code', 'designation', 'marque', 'stock']);
        return "### Équivalents de " . $it->code . ' — ' . $it->name . "\n" . $this->table($rows);
    }

    private function radar()
    {
        $svc = new RadarService();
        try { $snap = $svc->snapshot(); } catch (\Throwable $e) { return "⚠️ Le Radar n'a pas pu être calculé."; }
        if (!$snap) return "⚠️ Le Radar n'est pas encore installé (migration `radar_snapshots`).";
        $f = RadarService::filterFor($snap, $this->role);
        $titles = RadarService::sectionsFor($this->role);
        $o = "### Radar — mis à jour " . date('d/m H:i', strtotime($f['built_at'])) . "\nVue complète : `/radar` dans le menu ou page **Radar**.\n";
        foreach ($f['sections'] as $k => $sec) {
            $o .= "\n**" . $titles[$k] . "** : " . (int) $sec['count'] . (isset($sec['total']) && $this->finance() ? ' (' . $this->cell($sec['total']) . ' € TTC)' : '') . (isset($sec['value']) && $this->finance() ? ' (' . $this->cell($sec['value']) . ' € immobilisés)' : '') . "\n";
            $top = array_slice($sec['rows'], 0, 3);
            foreach ($top as $r) {
                if ($k === 'relance') $o .= '- ' . $r['code'] . ' ' . $r['name'] . ' — dernière commande il y a ' . $r['days'] . " j\n";
                elseif ($k === 'ruptures') $o .= '- ' . $r['code'] . ' ' . $r['name'] . ' — ' . $this->cell($r['stock']) . ' en stock, ' . $this->cell($r['days_left']) . " j de couverture\n";
                elseif ($k === 'devis') $o .= '- ' . $r['num'] . ' ' . $r['name'] . ' — il y a ' . $r['days'] . " j\n";
                elseif ($k === 'impayes') $o .= '- ' . $r['num'] . ' ' . $r['name'] . ' — ' . $r['days'] . " j de retard\n";
                elseif ($k === 'marge') $o .= '- ' . $r['code'] . ' ' . $r['name'] . ' — marge ' . $this->cell($r['marge']) . " %\n";
                elseif ($k === 'dormant') $o .= '- ' . $r['code'] . ' ' . $r['name'] . ' — ' . $this->cell($r['qty']) . " en stock sans vente\n";
            }
        }
        return $o;
    }

    // ─────────── pastilles d'alerte du bouton flottant (sans IA, cache 5 min) ───────────
    public function pulse()
    {
        $roleKey = 'nb:pulse:' . $this->role;
        try { $c = Cache::get($roleKey); if (is_array($c)) return $c; } catch (\Throwable $e) {}
        $items = [];
        $low = $this->tools->run('stock_alerts', ['kind' => 'low', 'limit' => 1]);
        if (!isset($low['error']) && (int) $low['total'] > 0) $items[] = ['label' => 'article(s) sous le seuil', 'n' => (int) $low['total'], 'tone' => 'warn', 'cmd' => '/alertes'];
        if ($this->finance()) {
            $u = $this->tools->run('unpaid_invoices', ['overdue_only' => true, 'limit' => 1]);
            if (!isset($u['error']) && (int) $u['nombre'] > 0) $items[] = ['label' => 'facture(s) en retard de paiement', 'n' => (int) $u['nombre'], 'tone' => 'bad', 'cmd' => '/impayes'];
        }
        if ($this->customers()) {
            $d = $this->tools->run('list_documents', ['type' => 'devis', 'from' => date('Y-m-d'), 'limit' => 1]);
            if (!isset($d['error']) && (int) $d['total_correspondant'] > 0) $items[] = ['label' => 'devis créé(s) aujourd\'hui', 'n' => (int) $d['total_correspondant'], 'tone' => 'info', 'cmd' => '/devis'];
        }
        try {
            $pk = (new RadarService())->peek();
            if ($pk) {
                $f = RadarService::filterFor($pk, $this->role); $lab = ['relance' => 'client(s) à relancer', 'ruptures' => 'rupture(s) prévisible(s)', 'devis' => 'devis sans suite'];
                foreach (['ruptures', 'relance', 'devis'] as $k) if (isset($f['sections'][$k]) && (int) $f['sections'][$k]['count'] > 0) $items[] = ['label' => $lab[$k], 'n' => (int) $f['sections'][$k]['count'], 'tone' => $k === 'ruptures' ? 'bad' : 'info', 'cmd' => '/radar'];
            }
        } catch (\Throwable $e) {}
        try { Cache::put($roleKey, $items, 300); } catch (\Throwable $e) {}
        return $items;
    }
}
