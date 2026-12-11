<?php

namespace App\Services\Negobot;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

/**
 * Outils LECTURE SEULE de NEGOBOT. Aucun INSERT/UPDATE/DELETE, aucune requête SQL libre :
 * chaque outil est une requête fixe, bornée (limites de lignes) et filtrée selon le rôle de l'utilisateur.
 */
class NegobotTools
{
    private $role;
    const CANCELLED = ['annulé', 'Annulé', 'annule', 'annulée', 'cancelled'];
    const SOLD = ['Expédié', 'expédié', 'en_cours', 'livré'];   // statuts de BL comptés dans le chiffre d'affaires

    public function __construct($role)
    {
        $this->role = (string) $role;
    }

    // ───────────── droits par rôle ─────────────
    public function finance() { return in_array($this->role, ['admin', 'master', 'comptable'], true); }
    public function customers() { return !in_array($this->role, ['preparateur', 'livreur'], true); }
    public function purchases() { return in_array($this->role, ['admin', 'master', 'comptable', 'preparateur'], true); }

    /** Définitions envoyées au modèle (seulement les outils permis pour ce rôle). */
    public function definitions($withWebTool = false)
    {
        $s = function ($type, $desc, $extra = []) { return array_merge(['type' => $type, 'description' => $desc], $extra); };
        $obj = function (array $props, array $req = []) { return ['type' => 'object', 'properties' => $props ?: new \stdClass(), 'required' => $req]; };
        $defs = [];

        $defs[] = ['name' => 'search_articles', 'description' => "Cherche des articles du catalogue par code, désignation, code-barres ou référence TecDoc (plusieurs mots = tous doivent correspondre). Renvoie code, désignation, marque, famille, prix de vente HT, stock total, emplacement.",
            'input_schema' => $obj(['query' => $s('string', 'Mots à chercher, ex: « plaquette frein clio » ou « 04465-02 »'), 'in_stock_only' => $s('boolean', 'Ne garder que les articles en stock'), 'limit' => $s('integer', 'Maximum 15')], ['query'])];
        $defs[] = ['name' => 'lookup', 'description' => "RECHERCHE UNIVERSELLE en UN seul appel : cherche un nom ou une référence à la fois dans les marques, fournisseurs, articles" . ($this->customers() ? ' et clients' : '') . ". À utiliser en premier pour tout terme isolé ou ambigu (ex: « NISSENS », « 111-02-2227 »). Si le résultat est vide, passe à web_search.",
            'input_schema' => $obj(['query' => $s('string', 'Nom, code ou référence')], ['query'])];
        $defs[] = ['name' => 'search_brands_suppliers', 'description' => "Cherche une MARQUE ou un FOURNISSEUR par nom ou code (ex: « NISSENS »). Renvoie, pour la marque : nombre d'articles, en stock, stock total, familles principales ; pour le fournisseur : code, coordonnées, nombre d'articles rattachés. À utiliser dès qu'un nom n'est ni un article ni un client.",
            'input_schema' => $obj(['query' => $s('string', 'Nom ou code de la marque / du fournisseur')], ['query'])];
        $defs[] = ['name' => 'get_article', 'description' => "Fiche détaillée d'un article (code exact ou code-barres) : stock par magasin, seuils, emplacement, équivalences, ventes des 12 derniers mois, derniers mouvements" . ($this->finance() ? ', prix d\'achat et marge.' : '.'),
            'input_schema' => $obj(['code' => $s('string', 'Code article exact, code-barres ou référence TecDoc')], ['code'])];
        $defs[] = ['name' => 'stock_alerts', 'description' => "Articles en alerte de stock : sous le seuil minimum (low), en rupture avec seuil défini (out) ou stock négatif (negative).",
            'input_schema' => $obj(['kind' => $s('string', 'low | out | negative', ['enum' => ['low', 'out', 'negative']]), 'limit' => $s('integer', 'Maximum 40')])];

        if ($this->customers()) {
            $defs[] = ['name' => 'search_customers', 'description' => "Cherche des clients par nom, code, ville, téléphone ou matricule fiscal. Renvoie solde, plafond, statut bloqué.",
                'input_schema' => $obj(['query' => $s('string', 'Nom, code, ville ou téléphone'), 'limit' => $s('integer', 'Maximum 15')], ['query'])];
            $defs[] = ['name' => 'get_customer', 'description' => "Fiche d'un client (code exact) : coordonnées, solde, plafond, impayés, derniers BL et factures, véhicules, articles les plus achetés sur 12 mois.",
                'input_schema' => $obj(['code' => $s('string', 'Code client exact')], ['code'])];
        }

        $types = $this->customers() ? ['devis', 'commande', 'bl', 'facture'] : ['commande', 'bl'];   // préparateur : commandes et BL à préparer (sans montants)
        if ($this->purchases()) { $types[] = 'commande_achat'; if ($this->finance()) $types[] = 'facture_achat'; }
        $docProps = ['type' => $s('string', 'Type de document', ['enum' => $types])];
        $defs[] = ['name' => 'list_documents', 'description' => "Liste des derniers documents (devis, commandes de vente, bons de livraison, factures" . ($this->purchases() ? ', commandes d\'achat' : '') . "), filtrables par client/fournisseur, statut et dates. Du plus récent au plus ancien.",
            'input_schema' => $obj(array_merge($docProps, ['party_code' => $s('string', 'Code client (ou code fournisseur pour les achats)'), 'status' => $s('string', 'Statut exact, ex: en_cours, Expédié, brouillon, validée'), 'from' => $s('string', 'Date AAAA-MM-JJ'), 'to' => $s('string', 'Date AAAA-MM-JJ'), 'limit' => $s('integer', 'Maximum 25')]), ['type'])];
        $defs[] = ['name' => 'get_document', 'description' => "Détail d'un document (en-tête + lignes) à partir de son numéro (numdoc).",
            'input_schema' => $obj(array_merge($docProps, ['numdoc' => $s('string', 'Numéro du document')]), ['type', 'numdoc'])];

        if ($this->finance()) {
            $defs[] = ['name' => 'sales_stats', 'description' => "Chiffre d'affaires et statistiques de vente sur une période (BL expédiés et en cours, avant retours). Regroupements : total, day, month, customer, article, vendeur, category.",
                'input_schema' => $obj(['from' => $s('string', 'AAAA-MM-JJ (défaut : début du mois)'), 'to' => $s('string', 'AAAA-MM-JJ (défaut : aujourd\'hui)'), 'group_by' => $s('string', 'total|day|month|customer|article|vendeur|category', ['enum' => ['total', 'day', 'month', 'customer', 'article', 'vendeur', 'category']]), 'limit' => $s('integer', 'Maximum 30')])];
            $defs[] = ['name' => 'unpaid_invoices', 'description' => "Factures de vente non réglées (échues ou non), triées par échéance, avec total dû.",
                'input_schema' => $obj(['party_code' => $s('string', 'Code client (facultatif)'), 'overdue_only' => $s('boolean', 'Seulement les échéances dépassées'), 'limit' => $s('integer', 'Maximum 30')])];
        }
        if ($this->finance() || $this->role === 'preparateur') {
            $defs[] = ['name' => 'reorder_suggestions', 'description' => "Aide au réapprovisionnement : articles dont le stock actuel est inférieur à la couverture voulue, d'après les ventes des derniers mois. Renvoie ventes, stock, quantité suggérée.",
                'input_schema' => $obj(['months' => $s('integer', 'Historique de ventes en mois (1 à 12, défaut 3)'), 'cover_months' => $s('number', 'Couverture voulue en mois de ventes (défaut 1.5)'), 'limit' => $s('integer', 'Maximum 30')])];
        }
        if ($withWebTool) {   // recherche web « maison » (fournisseurs IA sans recherche intégrée) : Tavily si clé, sinon DuckDuckGo
            $defs[] = ['name' => 'web_search', 'description' => "Recherche sur internet pour tout ce qui concerne les pièces détachées automobiles : référence constructeur (OE), équivalences, compatibilité véhicule, codes défaut, fiches techniques, procédures. Cite les liens des pages utilisées.",
                'input_schema' => $obj(['query' => $s('string', 'Requête de recherche précise, ex: « plaquettes de frein avant Renault Clio 4 1.5 dCi référence OE »')], ['query'])];
        }
        return $defs;
    }

    public function label($name)
    {
        $m = ['search_articles' => 'catalogue', 'get_article' => 'fiche article', 'stock_alerts' => 'alertes de stock', 'search_customers' => 'clients', 'get_customer' => 'fiche client',
            'list_documents' => 'documents', 'get_document' => 'détail document', 'sales_stats' => 'statistiques de vente', 'unpaid_invoices' => 'impayés', 'reorder_suggestions' => 'réapprovisionnement', 'web_search' => 'recherche web', 'search_brands_suppliers' => 'marques et fournisseurs', 'lookup' => 'recherche globale'];
        return isset($m[$name]) ? $m[$name] : $name;
    }

    /** Exécute un outil ; renvoie toujours un tableau (jamais d'exception vers le modèle). */
    public function run($name, array $a)
    {
        // Petit cache (90 s ; 10 min pour le web) : une même question reposée ne coûte ni requête SQL ni quota IA.
        $key = 'nb:t:' . $this->role . ':' . $name . ':' . md5(json_encode($a));
        try { $hit = Cache::get($key); } catch (\Throwable $e) { $hit = null; }
        if (is_array($hit)) return $hit;
        $res = $this->runNow($name, $a);
        if (!isset($res['error'])) { try { Cache::put($key, $res, $name === 'web_search' ? 600 : 90); } catch (\Throwable $e) {} }
        return $res;
    }

    private function runNow($name, array $a)
    {
        try {
            switch ($name) {
                case 'search_articles': return $this->searchArticles($a);
                case 'search_brands_suppliers': return $this->searchBrandsSuppliers($a);
                case 'lookup': return $this->lookup($a);
                case 'get_article': return $this->getArticle($a);
                case 'stock_alerts': return $this->stockAlerts($a);
                case 'search_customers': return $this->need($this->customers()) ?: $this->searchCustomers($a);
                case 'get_customer': return $this->need($this->customers()) ?: $this->getCustomer($a);
                case 'list_documents': return $this->listDocuments($a);
                case 'get_document': return $this->getDocument($a);
                case 'sales_stats': return $this->need($this->finance()) ?: $this->salesStats($a);
                case 'unpaid_invoices': return $this->need($this->finance()) ?: $this->unpaidInvoices($a);
                case 'web_search': return $this->webSearch($a);
                case 'reorder_suggestions': return $this->need($this->finance() || $this->role === 'preparateur') ?: $this->reorder($a);
            }
            return ['error' => "Outil inconnu : $name"];
        } catch (\Throwable $e) {
            \Log::warning('[negobot] outil ' . $name . ' : ' . $e->getMessage());
            return ['error' => 'La requête a échoué (' . mb_substr($e->getMessage(), 0, 160) . '). Reformule ou essaie autrement.'];
        }
    }

    private function need($ok) { return $ok ? null : ['error' => "Cette information n'est pas accessible avec le profil de cet utilisateur."]; }
    private function lim($a, $max, $def = 10) { return max(1, min($max, (int) (isset($a['limit']) ? $a['limit'] : $def))); }
    private function like($v) { return '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], trim((string) $v)) . '%'; }
    private function terms($q, $max = 5) { return array_slice(array_values(array_filter(preg_split('/\s+/u', trim((string) $q)), function ($x) { return $x !== ''; })), 0, $max); }
    private function n($v, $d = 2) { return $v === null ? null : round((float) $v, $d); }
    private function date($v, $def)
    {
        try { return $v ? Carbon::parse($v) : $def; } catch (\Throwable $e) { return $def; }
    }

    // ───────────── web ─────────────
    private function webSearch(array $a)
    {
        $q = trim((string) (isset($a['query']) ? $a['query'] : ''));
        if ($q === '') return ['error' => 'Requête vide.'];
        $q = mb_substr($q, 0, 200);
        $key = (string) config('negobot.tavily_key');
        if ($key !== '') {
            $r = Http::withToken($key)->timeout(20)->acceptJson()->post('https://api.tavily.com/search', ['query' => $q, 'max_results' => 5, 'search_depth' => 'basic', 'include_answer' => false]);
            if ($r->successful()) {
                $res = [];
                foreach ((array) $r->json('results') as $x) $res[] = ['titre' => mb_substr((string) ($x['title'] ?? ''), 0, 120), 'url' => (string) ($x['url'] ?? ''), 'extrait' => mb_substr((string) ($x['content'] ?? ''), 0, 600)];
                if ($res) return ['source' => 'tavily', 'resultats' => $res];
            }
        }
        // Sans clé (ou en secours) : DuckDuckGo, sans compte
        $r = Http::withHeaders(['User-Agent' => 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120 Safari/537.36', 'Accept-Language' => 'fr-FR,fr;q=0.9'])
            ->timeout(15)->asForm()->post('https://html.duckduckgo.com/html/', ['q' => $q, 'kl' => 'fr-fr']);
        if (!$r->successful()) return ['error' => 'Recherche web indisponible pour le moment.'];
        $html = (string) $r->body(); $res = [];
        if (preg_match_all('#<a[^>]+class="result__a"[^>]+href="([^"]+)"[^>]*>(.*?)</a>.*?<a[^>]+class="result__snippet"[^>]*>(.*?)</a>#s', $html, $m, PREG_SET_ORDER)) {
            foreach (array_slice($m, 0, 6) as $x) {
                $u = html_entity_decode($x[1]);
                if (preg_match('#uddg=([^&]+)#', $u, $mm)) $u = urldecode($mm[1]);
                if (strpos($u, '//') === 0) $u = 'https:' . $u;
                if (!preg_match('#^https?://#i', $u)) continue;
                $res[] = ['titre' => mb_substr(trim(html_entity_decode(strip_tags($x[2]))), 0, 120), 'url' => $u, 'extrait' => mb_substr(trim(html_entity_decode(strip_tags($x[3]))), 0, 400)];
            }
        }
        return $res ? ['source' => 'duckduckgo', 'resultats' => $res] : ['error' => 'Aucun résultat web exploitable. Reformule la recherche.'];
    }

    // ───────────── catalogue ─────────────
    private function searchArticles(array $a)
    {
        $terms = $this->terms(isset($a['query']) ? $a['query'] : '');
        if (!$terms) return ['error' => 'Requête vide.'];
        $hasNorm = \App\Services\RefNormalizer::ready();
        $q = DB::table('items')->leftJoin('brands', 'brands.id', '=', 'items.brand_id')->leftJoin('item_categories', 'item_categories.id', '=', 'items.category_id')
            ->leftJoin('suppliers', 'suppliers.code', '=', 'items.codefournisseur')->leftJoin('stocks', 'stocks.item_id', '=', 'items.id');
        foreach ($terms as $t) {
            $l = $this->like($t); $n = \App\Services\RefNormalizer::norm($t);
            // code, désignation, code-barres, TecDoc, MARQUE, FAMILLE, FOURNISSEUR (nom ou code) et référence normalisée (sans espaces ni tirets)
            $q->where(function ($w) use ($l, $n, $hasNorm, $t) {
                $w->where('items.code', 'like', $l)->orWhere('items.name', 'like', $l)->orWhere('items.barcode', 'like', $l)->orWhere('items.Ref_TecDoc', 'like', $l)
                  ->orWhere('brands.name', 'like', $l)->orWhere('item_categories.name', 'like', $l)->orWhere('suppliers.name', 'like', $l)
                  ->orWhere('items.codefournisseur', trim($t))->orWhere('items.codefournisseur_2', trim($t))->orWhere('items.codefournisseur_3', trim($t));
                if ($hasNorm && mb_strlen($n) >= 3) $w->orWhere('items.code_norm', 'like', $n . '%');
                if (mb_strlen($n) >= 3) \App\Services\RefNormalizer::appel($w, 'items.ref_appel_norm', $n, true);
            });
        }
        if (!empty($a['in_stock_only'])) $q->havingRaw('COALESCE(SUM(stocks.quantity), 0) > 0');
        $sel = ['items.id', 'items.code', 'items.name', 'items.sale_price', 'items.location', 'items.is_active', DB::raw('MAX(brands.name) as brand'), DB::raw('MAX(item_categories.name) as category'), DB::raw('MAX(suppliers.name) as supplier'), DB::raw('COALESCE(SUM(stocks.quantity), 0) as stock')];
        $rows = $q->select($sel)->groupBy('items.id')->orderByRaw('items.code = ? DESC', [trim(implode(' ', $terms))])->orderByRaw('stock DESC')->orderBy('items.code')->limit($this->lim($a, 15))->get();
        $out = ['count' => $rows->count(), 'note' => 'Prix de vente HT (tarif public). La recherche couvre code, désignation, code-barres, TecDoc, marque, famille et fournisseur ; les références sont comparées sans espaces ni tirets.', 'articles' => $rows->map(function ($r) {
            return ['code' => $r->code, 'designation' => $r->name, 'marque' => $r->brand, 'famille' => $r->category, 'fournisseur' => $r->supplier, 'prix_vente_ht' => $this->n($r->sale_price), 'stock_total' => $this->n($r->stock), 'emplacement' => $r->location, 'actif' => (bool) $r->is_active];
        })->all()];
        if ($rows->isEmpty()) $out['conseil'] = "Aucun article. Essaie search_brands_suppliers (marque ou fournisseur), search_customers (client), moins de mots, ou web_search si c'est une référence constructeur ou un sujet externe. Ne conclus pas « introuvable » avant d'avoir essayé au moins un de ces outils.";
        return $out;
    }

    /** Recherche universelle compacte : marques / fournisseurs + 8 articles + 5 clients, en un seul appel (économise les allers-retours avec le modèle). */
    private function lookup(array $a)
    {
        $t = trim((string) (isset($a['query']) ? $a['query'] : ''));
        if (mb_strlen($t) < 2) return ['error' => 'Requête trop courte.'];
        $bs = $this->searchBrandsSuppliers(['query' => $t]); unset($bs['conseil']);
        $ar = $this->searchArticles(['query' => $t, 'limit' => 8]);
        $out = ['marques' => $bs['marques'], 'fournisseurs' => $bs['fournisseurs'], 'articles' => isset($ar['articles']) ? $ar['articles'] : [], 'nb_articles_affiches' => isset($ar['count']) ? $ar['count'] : 0];
        if ($this->customers()) { $cu = $this->searchCustomers(['query' => $t, 'limit' => 5]); $out['clients'] = isset($cu['clients']) ? $cu['clients'] : []; }
        $empty = !$out['marques'] && !$out['fournisseurs'] && !$out['articles'] && empty($out['clients']);
        $out['conseil'] = $empty ? "Rien dans l'ERP pour « $t ». Utilise web_search (nom du métier, référence constructeur…) avant de conclure." : "Pour le détail : get_article (code exact), get_customer, ou search_articles avec plus de mots.";
        return $out;
    }

    /** Marque et/ou fournisseur par nom ou code : volumes d'articles et de stock (sans prix d'achat), coordonnées réservées aux profils autorisés. */
    private function searchBrandsSuppliers(array $a)
    {
        $t = trim((string) (isset($a['query']) ? $a['query'] : ''));
        if (mb_strlen($t) < 2) return ['error' => 'Requête trop courte.'];
        $l = $this->like($t);
        $stockSql = '(select coalesce(sum(s.quantity),0) from stocks s where s.item_id = items.id)';
        $res = ['marques' => [], 'fournisseurs' => []];
        foreach (DB::table('brands')->where('name', 'like', $l)->orderByRaw('name = ? DESC', [$t])->orderBy('name')->limit(5)->get(['id', 'name']) as $b) {
            $base = DB::table('items')->where('brand_id', $b->id);
            $cats = DB::table('items')->join('item_categories', 'item_categories.id', '=', 'items.category_id')->where('items.brand_id', $b->id)->select('item_categories.name', DB::raw('COUNT(*) as n'))->groupBy('item_categories.name')->orderByDesc('n')->limit(5)->get();
            $res['marques'][] = ['marque' => $b->name, 'articles' => (clone $base)->count(), 'articles_actifs' => (clone $base)->where('is_active', 1)->count(),
                'articles_en_stock' => (clone $base)->whereRaw($stockSql . ' > 0')->count(), 'stock_total' => $this->n((clone $base)->sum(DB::raw($stockSql))),
                'familles_principales' => $cats->map(function ($c) { return $c->name . ' (' . $c->n . ')'; })->all()];
        }
        foreach (DB::table('suppliers')->where(function ($w) use ($l, $t) { $w->where('name', 'like', $l)->orWhere('code', $t); })->orderByRaw('name = ? DESC', [$t])->orderBy('name')->limit(5)->get() as $su) {
            $base = DB::table('items')->where(function ($w) use ($su) { $w->where('codefournisseur', $su->code)->orWhere('codefournisseur_2', $su->code)->orWhere('codefournisseur_3', $su->code); });
            $row = ['fournisseur' => $su->name, 'code' => $su->code, 'articles_rattaches' => (clone $base)->count(), 'articles_en_stock' => (clone $base)->whereRaw($stockSql . ' > 0')->count()];
            if ($this->customers()) { $row['ville'] = $su->city; $row['pays'] = $su->country; $row['telephone'] = $su->phone1; $row['email'] = $su->email; }
            if ($this->finance()) $row['solde'] = $this->n($su->solde);
            $res['fournisseurs'][] = $row;
        }
        if (!$res['marques'] && !$res['fournisseurs']) $res['conseil'] = "Aucune marque ni fournisseur de ce nom. Essaie search_articles ou, si c'est un nom du métier, web_search.";
        else $res['conseil'] = "Pour voir les articles de cette marque / de ce fournisseur, appelle search_articles avec son nom (la recherche couvre marque et fournisseur).";
        return $res;
    }

    private function findItem($code)
    {
        $code = trim((string) $code);
        $found = DB::table('items')->where('code', $code)->orWhere('barcode', $code)->orWhere('Ref_TecDoc', $code)->orderByRaw('code = ? DESC', [$code])->first();
        if (!$found && \App\Services\RefNormalizer::hasAppel()) {          // référence d'appel exacte (un seul article, sinon ambigu)
            $rows = DB::table('items')->where(function ($w) use ($code) { \App\Services\RefNormalizer::appel($w, 'ref_appel_norm', \App\Services\RefNormalizer::norm($code), false); })->limit(2)->get();
            if ($rows->count() === 1) $found = $rows[0];
        }
        return $found;
    }

    private function getArticle(array $a)
    {
        $it = $this->findItem(isset($a['code']) ? $a['code'] : '');
        if (!$it) return ['error' => 'Article introuvable. Essaie search_articles.'];
        $stocks = DB::table('stocks')->join('stores', 'stores.id', '=', 'stocks.store_id')->where('stocks.item_id', $it->id)->get(['stores.name as magasin', 'stocks.quantity', 'stocks.min_quantity', 'stocks.max_quantity']);
        $eqIds = DB::table('item_equivalents')->where('item_id', $it->id)->pluck('equivalent_item_id')->merge(DB::table('item_equivalents')->where('equivalent_item_id', $it->id)->pluck('item_id'))->unique()->take(12)->values()->all();
        $eq = $eqIds ? DB::table('items')->leftJoin('stocks', 'stocks.item_id', '=', 'items.id')->whereIn('items.id', $eqIds)->groupBy('items.id')
            ->select('items.code', 'items.name', 'items.sale_price', DB::raw('COALESCE(SUM(stocks.quantity),0) as stock'))->get() : collect();
        $since = Carbon::now()->subMonths(12)->startOfMonth();
        $sales = DB::table('delivery_note_lines as l')->join('delivery_notes as d', 'd.id', '=', 'l.delivery_note_id')->where('l.article_code', $it->code)->whereNotIn('d.status', self::CANCELLED)->where('d.delivery_date', '>=', $since)
            ->selectRaw("DATE_FORMAT(d.delivery_date, '%Y-%m') as m, SUM(l.delivered_quantity) as qty")->groupByRaw("DATE_FORMAT(d.delivery_date, '%Y-%m')")->orderBy('m')->get();
        $mv = DB::table('stock_movements as m')->leftJoin('stores', 'stores.id', '=', 'm.store_id')->where('m.item_id', $it->id)->orderByDesc('m.id')->limit(8)
            ->get(['m.created_at', 'm.type', 'm.quantity', 'm.reference', 'stores.name as magasin']);
        $out = [
            'code' => $it->code, 'designation' => $it->name, 'description' => $it->description, 'code_barres' => $it->barcode, 'ref_tecdoc' => $it->Ref_TecDoc, 'actif' => (bool) $it->is_active,
            'marque' => DB::table('brands')->where('id', $it->brand_id)->value('name'), 'famille' => DB::table('item_categories')->where('id', $it->category_id)->value('name'),
            'prix_vente_ht' => $this->n($it->sale_price), 'emplacement' => $it->location, 'seuil_min' => $this->n($it->stock_min), 'seuil_max' => $this->n($it->stock_max),
            'stock_par_magasin' => $stocks->map(function ($s) { return ['magasin' => $s->magasin, 'quantite' => $this->n($s->quantity), 'min' => $this->n($s->min_quantity), 'max' => $this->n($s->max_quantity)]; })->all(),
            'stock_total' => $this->n($stocks->sum('quantity')),
            'equivalents' => $eq->map(function ($e) { return ['code' => $e->code, 'designation' => $e->name, 'prix_vente_ht' => $this->n($e->sale_price), 'stock' => $this->n($e->stock)]; })->all(),
            'ventes_12_mois' => $sales->map(function ($s) { return ['mois' => $s->m, 'quantite' => $this->n($s->qty)]; })->all(),
            'derniers_mouvements' => $mv->map(function ($m) { return ['date' => (string) $m->created_at, 'type' => $m->type, 'quantite' => $this->n($m->quantity), 'reference' => $m->reference, 'magasin' => $m->magasin]; })->all(),
        ];
        if ($this->finance()) {
            $net = (float) $it->cost_price * (1 - (float) $it->remise_achat / 100);
            $out['achat'] = ['prix_achat_brut' => $this->n($it->cost_price), 'remise_achat_pct' => $this->n($it->remise_achat), 'cout_net' => $this->n($net), 'marge_pct_sur_vente' => $it->sale_price > 0 ? $this->n(($it->sale_price - $net) / $it->sale_price * 100, 1) : null,
                'fournisseurs' => array_values(array_filter([$it->codefournisseur, $it->codefournisseur_2, $it->codefournisseur_3]))];
        }
        return $out;
    }

    private function stockAlerts(array $a)
    {
        $kind = isset($a['kind']) ? $a['kind'] : 'low';
        $q = DB::table('stocks')->join('items', 'items.id', '=', 'stocks.item_id')->join('stores', 'stores.id', '=', 'stocks.store_id');
        if ($kind === 'negative') $q->where('stocks.quantity', '<', 0);
        elseif ($kind === 'out') $q->where('stocks.min_quantity', '>', 0)->where('stocks.quantity', '<=', 0);
        else $q->where('stocks.min_quantity', '>', 0)->whereColumn('stocks.quantity', '<', 'stocks.min_quantity');
        $q->where(function ($w) { $w->where('items.is_active', 1)->orWhereNull('items.is_active'); });
        $total = (clone $q)->count();
        $rows = $q->orderBy('stocks.quantity')->limit($this->lim($a, 40, 20))->get(['items.code', 'items.name', 'stores.name as magasin', 'stocks.quantity', 'stocks.min_quantity']);
        return ['kind' => $kind, 'total' => $total, 'affiches' => $rows->count(), 'articles' => $rows->map(function ($r) {
            return ['code' => $r->code, 'designation' => $r->name, 'magasin' => $r->magasin, 'stock' => $this->n($r->quantity), 'seuil_min' => $this->n($r->min_quantity)];
        })->all()];
    }

    // ───────────── clients ─────────────
    private function searchCustomers(array $a)
    {
        $terms = $this->terms(isset($a['query']) ? $a['query'] : '');
        if (!$terms) return ['error' => 'Requête vide.'];
        $q = DB::table('customers');
        foreach ($terms as $t) {
            $l = $this->like($t);
            $q->where(function ($w) use ($l) { $w->where('code', 'like', $l)->orWhere('name', 'like', $l)->orWhere('city', 'like', $l)->orWhere('phone1', 'like', $l)->orWhere('phone2', 'like', $l)->orWhere('matfiscal', 'like', $l); });
        }
        $rows = $q->orderBy('name')->limit($this->lim($a, 15))->get(['code', 'name', 'city', 'phone1', 'type', 'solde', 'plafond', 'blocked', 'risque']);
        return ['count' => $rows->count(), 'clients' => $rows->map(function ($c) {
            return ['code' => $c->code, 'nom' => $c->name, 'ville' => $c->city, 'tel' => $c->phone1, 'type' => $c->type, 'solde' => $this->n($c->solde), 'plafond' => $this->n($c->plafond), 'bloque' => (bool) $c->blocked, 'risque' => $c->risque];
        })->all()];
    }

    private function getCustomer(array $a)
    {
        $c = DB::table('customers')->where('code', trim((string) (isset($a['code']) ? $a['code'] : '')))->first();
        if (!$c) return ['error' => 'Client introuvable. Essaie search_customers.'];
        $bl = DB::table('delivery_notes')->where('numclient', $c->code)->orderByDesc('delivery_date')->limit(5)->get(['numdoc', 'delivery_date', 'status', 'total_ttc', 'invoiced']);
        $inv = DB::table('invoices')->where('numclient', $c->code)->orderByDesc('invoice_date')->limit(5)->get(['numdoc', 'invoice_date', 'due_date', 'status', 'total_ttc', 'paid']);
        $unpaid = DB::table('invoices')->where('numclient', $c->code)->whereNotIn('status', self::CANCELLED)->where(function ($w) { $w->whereNull('paid')->orWhere('paid', 0); });
        $top = DB::table('delivery_note_lines as l')->join('delivery_notes as d', 'd.id', '=', 'l.delivery_note_id')->where('d.numclient', $c->code)->whereNotIn('d.status', self::CANCELLED)
            ->where('d.delivery_date', '>=', Carbon::now()->subMonths(12))->groupBy('l.article_code')->orderByDesc(DB::raw('SUM(l.total_ligne_ht)'))->limit(8)
            ->get(['l.article_code', DB::raw('SUM(l.delivered_quantity) as qty'), DB::raw('SUM(l.total_ligne_ht) as ca')]);
        $veh = DB::table('vehicles')->where('customer_id', $c->id)->limit(6)->get(['brand_name', 'model_name', 'engine_description', 'license_plate']);
        return [
            'code' => $c->code, 'nom' => $c->name, 'type' => $c->type, 'adresse' => trim($c->address . ' ' . $c->city), 'tel' => $c->phone1, 'email' => $c->email, 'matricule_fiscal' => $c->matfiscal,
            'solde' => $this->n($c->solde), 'plafond' => $this->n($c->plafond), 'bloque' => (bool) $c->blocked, 'risque' => $c->risque,
            'factures_impayees' => ['nombre' => (clone $unpaid)->count(), 'total_ttc' => $this->n((clone $unpaid)->sum('total_ttc'))],
            'derniers_bl' => $bl->map(function ($d) { return ['numdoc' => $d->numdoc, 'date' => substr((string) $d->delivery_date, 0, 10), 'statut' => $d->status, 'total_ttc' => $this->n($d->total_ttc), 'facture' => (bool) $d->invoiced]; })->all(),
            'dernieres_factures' => $inv->map(function ($d) { return ['numdoc' => $d->numdoc, 'date' => substr((string) $d->invoice_date, 0, 10), 'echeance' => substr((string) $d->due_date, 0, 10), 'statut' => $d->status, 'total_ttc' => $this->n($d->total_ttc), 'payee' => (bool) $d->paid]; })->all(),
            'top_articles_12_mois' => $top->map(function ($t) { return ['article' => $t->article_code, 'quantite' => $this->n($t->qty), 'ca_ht' => $this->n($t->ca)]; })->all(),
            'vehicules' => $veh->map(function ($v) { return trim($v->brand_name . ' ' . $v->model_name . ' ' . $v->engine_description) . ($v->license_plate ? ' (' . $v->license_plate . ')' : ''); })->all(),
        ];
    }

    // ───────────── documents ─────────────
    private function docMap($type)
    {
        $maps = [
            'devis'          => ['table' => 'quotes', 'date' => 'quote_date', 'party' => 'customer', 'key' => 'numclient', 'lines' => 'quote_lines', 'fk' => 'quote_id', 'qty' => 'quantity'],
            'commande'       => ['table' => 'sales_orders', 'date' => 'order_date', 'party' => 'customer', 'key' => 'numclient', 'lines' => 'sales_order_lines', 'fk' => 'sales_order_id', 'qty' => 'ordered_quantity'],
            'bl'             => ['table' => 'delivery_notes', 'date' => 'delivery_date', 'party' => 'customer', 'key' => 'numclient', 'lines' => 'delivery_note_lines', 'fk' => 'delivery_note_id', 'qty' => 'delivered_quantity'],
            'facture'        => ['table' => 'invoices', 'date' => 'invoice_date', 'party' => 'customer', 'key' => 'numclient', 'lines' => 'invoice_lines', 'fk' => 'invoice_id', 'qty' => 'quantity'],
            'commande_achat' => ['table' => 'purchase_orders', 'date' => 'order_date', 'party' => 'supplier', 'key' => 'supplier_id', 'lines' => 'purchase_order_lines', 'fk' => 'purchase_order_id', 'qty' => 'ordered_quantity'],
            'facture_achat'  => ['table' => 'purchase_invoices', 'date' => 'invoice_date', 'party' => 'supplier', 'key' => 'supplier_id', 'lines' => null, 'fk' => null, 'qty' => null],
        ];
        return isset($maps[$type]) ? $maps[$type] : null;
    }

    private function docAllowed($type)
    {
        if (in_array($type, ['commande', 'bl'], true)) return true;
        if (in_array($type, ['devis', 'facture'], true)) return $this->customers();
        if ($type === 'commande_achat') return $this->purchases();
        if ($type === 'facture_achat') return $this->finance();
        return false;
    }

    /** Montants visibles ? Gestion : oui ; vendeur : prix de vente oui, achats non ; préparateur/livreur : jamais. */
    private function amounts($type)
    {
        if ($this->finance()) return true;
        if (in_array($type, ['commande_achat', 'facture_achat'], true)) return false;
        return $this->customers();
    }

    private function listDocuments(array $a)
    {
        $type = isset($a['type']) ? $a['type'] : '';
        $m = $this->docMap($type);
        if (!$m || !$this->docAllowed($type)) return ['error' => "Type de document indisponible pour ce profil : $type"];
        if ($type === 'devis') return $this->listQuotes($a);
        $t = $m['table'];
        $q = DB::table($t);
        if ($m['party'] === 'customer') $q->leftJoin('customers as p', 'p.code', '=', $t . '.numclient');
        else $q->leftJoin('suppliers as p', 'p.id', '=', $t . '.supplier_id');
        if (!empty($a['party_code'])) $q->where('p.code', trim($a['party_code']));
        if (!empty($a['status'])) $q->where($t . '.status', $a['status']);
        if (!empty($a['from'])) $q->whereDate($t . '.' . $m['date'], '>=', $this->date($a['from'], Carbon::now()->subMonth())->toDateString());
        if (!empty($a['to'])) $q->whereDate($t . '.' . $m['date'], '<=', $this->date($a['to'], Carbon::now())->toDateString());
        $total = (clone $q)->count();
        $rows = $q->orderByDesc($t . '.' . $m['date'])->orderByDesc($t . '.id')->limit($this->lim($a, 25, 10))
            ->get([$t . '.numdoc', $t . '.' . $m['date'] . ' as d', $t . '.status', $t . '.total_ht', $t . '.total_ttc', 'p.code as party_code', 'p.name as party_name']);
        $hideAmounts = !$this->amounts($type);
        return ['type' => $type, 'total_correspondant' => $total, 'documents' => $rows->map(function ($r) use ($hideAmounts) {
            $o = ['numdoc' => $r->numdoc, 'date' => substr((string) $r->d, 0, 10), 'statut' => $r->status, 'tiers' => trim($r->party_code . ' ' . $r->party_name)];
            if (!$hideAmounts) { $o['total_ht'] = $this->n($r->total_ht); $o['total_ttc'] = $this->n($r->total_ttc); }
            return $o;
        })->all()];
    }

    // Les devis de l'ERP vivent dans entetepanier (type = devis) + panier (lignes), numérotés DEV-{id}.
    private function listQuotes(array $a)
    {
        $q = DB::table('entetepanier as e')->leftJoin('customers as p', 'p.code', '=', 'e.user_id')->where('e.type', 'devis');
        if (!empty($a['party_code'])) $q->where('e.user_id', trim($a['party_code']));
        if (!empty($a['status'])) $q->where('e.status', $a['status']);
        if (!empty($a['from'])) $q->whereDate('e.created_at', '>=', $this->date($a['from'], Carbon::now()->subMonth())->toDateString());
        if (!empty($a['to'])) $q->whereDate('e.created_at', '<=', $this->date($a['to'], Carbon::now())->toDateString());
        $total = (clone $q)->count();
        $rows = $q->orderByDesc('e.created_at')->orderByDesc('e.id')->limit($this->lim($a, 25, 10))
            ->get(['e.id', 'e.created_at as d', 'e.status', 'e.user_id', 'e.CustomerName', 'p.name as pname']);
        $tot = $rows->isEmpty() ? collect() : DB::table('panier')->whereIn('entetepanier_id', $rows->pluck('id')->all())->groupBy('entetepanier_id')
            ->selectRaw('entetepanier_id as id, SUM(quantity * price * (1 - COALESCE(remise,0)/100)) as ht, COUNT(*) as n')->get()->keyBy('id');
        return ['type' => 'devis', 'total_correspondant' => $total, 'documents' => $rows->map(function ($r) use ($tot) {
            $t = isset($tot[$r->id]) ? $tot[$r->id] : null;
            return ['numdoc' => 'DEV-' . $r->id, 'date' => substr((string) $r->d, 0, 10), 'statut' => $r->status,
                'tiers' => trim($r->user_id . ' ' . ($r->pname ?: $r->CustomerName)), 'nb_lignes' => $t ? (int) $t->n : 0, 'total_ht' => $t ? $this->n($t->ht) : 0];
        })->all()];
    }

    private function getQuote(array $a)
    {
        $id = (int) preg_replace('/\D+/', '', (string) (isset($a['numdoc']) ? $a['numdoc'] : ''));
        $h = $id ? DB::table('entetepanier')->where('id', $id)->where('type', 'devis')->first() : null;
        if (!$h) return ['error' => 'Devis introuvable (les devis sont numérotés DEV-' . 'identifiant ; utilise list_documents pour retrouver le dernier).'];
        $c = DB::table('customers')->where('code', $h->user_id)->first(['code', 'name']);
        $lines = DB::table('panier')->where('entetepanier_id', $h->id)->orderBy('id')->limit(80)->get(['item_reference', 'item_name', 'quantity', 'price', 'remise']);
        $ht = 0; $out = [];
        foreach ($lines as $l) {
            $t = (float) $l->quantity * (float) $l->price * (1 - (float) $l->remise / 100); $ht += $t;
            $out[] = ['article' => $l->item_reference, 'designation' => $l->item_name, 'quantite' => $this->n($l->quantity), 'prix_unitaire_ht' => $this->n($l->price), 'remise_pct' => $this->n($l->remise), 'total_ht' => $this->n($t)];
        }
        return ['type' => 'devis', 'numdoc' => 'DEV-' . $h->id, 'date' => substr((string) $h->created_at, 0, 10), 'statut' => $h->status,
            'tiers' => $c ? $c->code . ' ' . $c->name : trim($h->user_id . ' ' . $h->CustomerName), 'total_ht' => $this->n($ht), 'lignes' => $out];
    }

    private function getDocument(array $a)
    {
        $type = isset($a['type']) ? $a['type'] : '';
        $m = $this->docMap($type);
        if (!$m || !$this->docAllowed($type)) return ['error' => "Type de document indisponible pour ce profil : $type"];
        if ($type === 'devis') return $this->getQuote($a);
        $t = $m['table'];
        $h = DB::table($t)->where('numdoc', trim((string) (isset($a['numdoc']) ? $a['numdoc'] : '')))->first();
        if (!$h) return ['error' => 'Document introuvable.'];
        $hide = !$this->amounts($type);
        $out = ['type' => $type, 'numdoc' => $h->numdoc, 'date' => substr((string) $h->{$m['date']}, 0, 10), 'statut' => $h->status, 'notes' => isset($h->notes) ? $h->notes : null];
        if ($m['party'] === 'customer') { $c = DB::table('customers')->where('code', $h->numclient)->first(['code', 'name']); $out['tiers'] = $c ? $c->code . ' ' . $c->name : $h->numclient; }
        else { $s = DB::table('suppliers')->where('id', $h->supplier_id)->first(['code', 'name']); $out['tiers'] = $s ? $s->code . ' ' . $s->name : $h->supplier_id; }
        if (!$hide) { $out['total_ht'] = $this->n($h->total_ht); $out['total_ttc'] = $this->n($h->total_ttc); }
        if ($m['lines']) {
            $cols = ['article_code', $m['qty'] . ' as qty'];
            if (!$hide) { $cols[] = 'unit_price_ht'; $cols[] = 'remise'; $cols[] = 'total_ligne_ht'; }
            $lines = DB::table($m['lines'])->where($m['fk'], $h->id)->orderBy('id')->limit(80)->get($cols);
            $names = DB::table('items')->whereIn('code', $lines->pluck('article_code')->all())->pluck('name', 'code');
            $out['lignes'] = $lines->map(function ($l) use ($names, $hide) {
                $o = ['article' => $l->article_code, 'designation' => isset($names[$l->article_code]) ? $names[$l->article_code] : null, 'quantite' => $this->n($l->qty)];
                if (!$hide) { $o['prix_unitaire_ht'] = $this->n($l->unit_price_ht); $o['remise_pct'] = $this->n($l->remise); $o['total_ht'] = $this->n($l->total_ligne_ht); }
                return $o;
            })->all();
        }
        return $out;
    }

    // ───────────── finance ─────────────
    private function salesStats(array $a)
    {
        $from = $this->date(isset($a['from']) ? $a['from'] : null, Carbon::now()->startOfMonth())->startOfDay();
        $to = $this->date(isset($a['to']) ? $a['to'] : null, Carbon::now())->endOfDay();
        $g = isset($a['group_by']) ? $a['group_by'] : 'total';
        $lim = $this->lim($a, 30, 15);
        $base = function () use ($from, $to) { return DB::table('delivery_notes as d')->whereIn('d.status', self::SOLD)->whereBetween('d.delivery_date', [$from->format('Y-m-d H:i:s'), $to->format('Y-m-d H:i:s')]); };
        $meta = ['periode' => $from->toDateString() . ' → ' . $to->toDateString(), 'base' => 'BL expédiés ou en cours, avant déduction des retours, montants HT'];
        if ($g === 'total') {
            $r = $base()->selectRaw('COUNT(*) as bl, COALESCE(SUM(d.total_ht),0) as ht, COALESCE(SUM(d.total_ttc),0) as ttc')->first();
            $ret = DB::table('sales_returns')->whereBetween('return_date', [$from->format('Y-m-d H:i:s'), $to->format('Y-m-d H:i:s')])->selectRaw('COUNT(*) as n, COALESCE(SUM(total_ht),0) as ht')->first();
            return $meta + ['nombre_bl' => (int) $r->bl, 'ca_ht' => $this->n($r->ht), 'ca_ttc' => $this->n($r->ttc), 'retours_ht' => $this->n($ret->ht), 'retours_nombre' => (int) $ret->n, 'ca_net_ht' => $this->n($r->ht - $ret->ht)];
        }
        if ($g === 'day' || $g === 'month') {
            $fmt = $g === 'day' ? '%Y-%m-%d' : '%Y-%m';
            $rows = $base()->selectRaw("DATE_FORMAT(d.delivery_date, '$fmt') as k, COUNT(*) as bl, SUM(d.total_ht) as ht")->groupByRaw("DATE_FORMAT(d.delivery_date, '$fmt')")->orderBy('k')->limit(400)->get();
            return $meta + ['lignes' => $rows->map(function ($r) { return ['periode' => $r->k, 'bl' => (int) $r->bl, 'ca_ht' => $this->n($r->ht)]; })->all()];
        }
        if ($g === 'customer' || $g === 'vendeur') {
            $q = $base();
            if ($g === 'customer') $q->leftJoin('customers as c', 'c.code', '=', 'd.numclient')->groupBy('d.numclient')->selectRaw('d.numclient as k, MAX(c.name) as label, COUNT(*) as bl, SUM(d.total_ht) as ht');
            else $q->groupBy('d.vendeur')->selectRaw('d.vendeur as k, d.vendeur as label, COUNT(*) as bl, SUM(d.total_ht) as ht');
            $rows = $q->orderByDesc('ht')->limit($lim)->get();
            return $meta + ['classement_par' => $g, 'lignes' => $rows->map(function ($r) { return ['code' => $r->k, 'nom' => $r->label, 'bl' => (int) $r->bl, 'ca_ht' => $this->n($r->ht)]; })->all()];
        }
        // article / category : via les lignes de BL
        $q = $base()->join('delivery_note_lines as l', 'l.delivery_note_id', '=', 'd.id');
        if ($g === 'article') {
            $q->leftJoin('items as i', 'i.code', '=', 'l.article_code')->groupBy('l.article_code')->selectRaw('l.article_code as k, MAX(i.name) as label, SUM(l.delivered_quantity) as qty, SUM(l.total_ligne_ht) as ht');
        } else {
            $q->leftJoin('items as i', 'i.code', '=', 'l.article_code')->leftJoin('item_categories as ic', 'ic.id', '=', 'i.category_id')->groupBy('i.category_id')->selectRaw('i.category_id as k, MAX(ic.name) as label, SUM(l.delivered_quantity) as qty, SUM(l.total_ligne_ht) as ht');
        }
        $rows = $q->orderByDesc('ht')->limit($lim)->get();
        return $meta + ['classement_par' => $g, 'lignes' => $rows->map(function ($r) { return ['code' => $r->k, 'nom' => $r->label, 'quantite' => $this->n($r->qty), 'ca_ht' => $this->n($r->ht)]; })->all()];
    }

    private function unpaidInvoices(array $a)
    {
        $q = DB::table('invoices as v')->leftJoin('customers as c', 'c.code', '=', 'v.numclient')->whereNotIn('v.status', self::CANCELLED)->where(function ($w) { $w->whereNull('v.paid')->orWhere('v.paid', 0); });
        if (!empty($a['party_code'])) $q->where('v.numclient', trim($a['party_code']));
        if (!empty($a['overdue_only'])) $q->whereDate('v.due_date', '<', Carbon::now()->toDateString());
        $tot = (clone $q)->selectRaw('COUNT(*) as n, COALESCE(SUM(v.total_ttc),0) as s')->first();
        $rows = $q->orderBy('v.due_date')->limit($this->lim($a, 30, 15))->get(['v.numdoc', 'v.invoice_date', 'v.due_date', 'v.total_ttc', 'v.numclient', 'c.name']);
        $today = Carbon::now()->startOfDay();
        return ['nombre' => (int) $tot->n, 'total_ttc_du' => $this->n($tot->s), 'note' => 'Les acomptes ou règlements partiels ne sont pas déduits : le total est celui des factures non marquées payées.', 'factures' => $rows->map(function ($r) use ($today) {
            $late = $r->due_date ? $today->diffInDays(Carbon::parse($r->due_date)->startOfDay(), false) : null;
            return ['numdoc' => $r->numdoc, 'client' => trim($r->numclient . ' ' . $r->name), 'date' => substr((string) $r->invoice_date, 0, 10), 'echeance' => substr((string) $r->due_date, 0, 10), 'jours_de_retard' => $late !== null && $late < 0 ? -$late : 0, 'total_ttc' => $this->n($r->total_ttc)];
        })->all()];
    }

    private function reorder(array $a)
    {
        $months = max(1, min(12, (int) (isset($a['months']) ? $a['months'] : 3)));
        $cover = max(0.5, min(6, (float) (isset($a['cover_months']) ? $a['cover_months'] : 1.5)));
        $since = Carbon::now()->subMonths($months)->startOfDay();
        $sold = DB::table('delivery_note_lines as l')->join('delivery_notes as d', 'd.id', '=', 'l.delivery_note_id')->whereNotIn('d.status', self::CANCELLED)->where('d.delivery_date', '>=', $since)
            ->groupBy('l.article_code')->select('l.article_code', DB::raw('SUM(l.delivered_quantity) as sold'));
        $stock = DB::table('stocks')->groupBy('item_id')->select('item_id', DB::raw('SUM(quantity) as qty'));
        $q = DB::table('items')->joinSub($sold, 's', 's.article_code', '=', 'items.code')->leftJoinSub($stock, 'st', 'st.item_id', '=', 'items.id')
            ->where(function ($w) { $w->where('items.is_active', 1)->orWhereNull('items.is_active'); })
            ->whereRaw('s.sold > 0')->whereRaw('COALESCE(st.qty, 0) < (s.sold / ?) * ?', [$months, $cover]);
        $rows = $q->orderByRaw('((s.sold / ?) * ?) - COALESCE(st.qty, 0) DESC', [$months, $cover])->limit($this->lim($a, 30, 20))
            ->get(['items.code', 'items.name', 's.sold', DB::raw('COALESCE(st.qty, 0) as stock'), 'items.stock_min', 'items.cost_price', 'items.remise_achat', 'items.codefournisseur']);
        $fin = $this->finance();
        return ['historique_mois' => $months, 'couverture_voulue_mois' => $cover, 'note' => 'Quantité suggérée = ventes mensuelles moyennes × couverture − stock actuel (tous magasins). À valider selon délais fournisseur et saisonnalité.',
            'articles' => $rows->map(function ($r) use ($months, $cover, $fin) {
                $avg = (float) $r->sold / $months;
                $o = ['code' => $r->code, 'designation' => $r->name, 'vendu' => $this->n($r->sold), 'moyenne_mensuelle' => $this->n($avg), 'stock_actuel' => $this->n($r->stock), 'quantite_suggeree' => (int) max(0, ceil($avg * $cover - (float) $r->stock)), 'fournisseur' => $r->codefournisseur];
                if ($fin) $o['cout_net_unitaire'] = $this->n((float) $r->cost_price * (1 - (float) $r->remise_achat / 100));
                return $o;
            })->all()];
    }
}
