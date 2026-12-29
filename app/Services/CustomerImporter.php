<?php

namespace App\Services;

use App\Imports\CustomersRawImport;
use App\Models\Souche;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

/**
 * Import Excel / CSV des clients.
 *
 *  - le code client n'est JAMAIS lu dans le fichier : chaque nouveau client reçoit le numéro suivant de la souche « client »
 *    (préfixe + suffixe + numéro, comme à la création manuelle), dans l'ordre du fichier ;
 *  - un nom déjà présent dans la base, ou répété dans le fichier, n'est pas importé (comparaison sans tenir compte des
 *    majuscules, des accents, de la ponctuation et des espaces multiples) ;
 *  - tout ou rien : l'écriture se fait dans une seule transaction, la souche est verrouillée pendant ce temps.
 */
class CustomerImporter
{
    const MAX_ROWS = 20000;

    /** en-tête normalisé => champ */
    private static $ALIASES = [
        'name'             => ['nom', 'name', 'nom_client', 'client', 'raison_sociale', 'designation', 'societe'],
        'type'             => ['type', 'type_client', 'categorie'],
        'email'            => ['email', 'e_mail', 'mail', 'courriel'],
        'phone1'           => ['telephone_1', 'telephone1', 'telephone', 'tel', 'tel_1', 'tel1', 'phone1', 'phone', 'mobile', 'gsm'],
        'phone2'           => ['telephone_2', 'telephone2', 'tel_2', 'tel2', 'phone2', 'fixe'],
        'address'          => ['adresse', 'address', 'adresse_facturation'],
        'address_delivery' => ['adresse_livraison', 'adresse_de_livraison', 'address_delivery', 'livraison'],
        'city'             => ['ville', 'city'],
        'country'          => ['pays', 'country'],
        'matfiscal'        => ['matricule_fiscal', 'matricule_fiscale', 'matfiscal', 'mf', 'tva_intracommunautaire', 'siret'],
        'bank_no'          => ['compte_bancaire', 'bank_no', 'iban', 'rib', 'banque'],
        'plafond'          => ['plafond', 'plafond_credit', 'encours_max'],
        'risque'           => ['risque', 'risk'],
        'tva'              => ['groupe_tva', 'tva', 'groupe_de_tva'],
        'discount'         => ['groupe_remise', 'remise', 'groupe_de_remise'],
        'mode'             => ['mode_de_paiement', 'mode_paiement', 'mode_de_reglement', 'mode_reglement'],
        'term'             => ['condition_de_paiement', 'condition_paiement', 'delai_de_paiement', 'delai_paiement', 'echeance'],
    ];

    private static $MAXLEN = [
        'name' => 255, 'email' => 255, 'phone1' => 20, 'phone2' => 20, 'address' => 255, 'address_delivery' => 255,
        'city' => 100, 'country' => 100, 'matfiscal' => 100, 'bank_no' => 100, 'risque' => 100,
    ];

    private static $LABELS = [
        'name' => 'Nom', 'email' => 'Email', 'phone1' => 'Téléphone 1', 'phone2' => 'Téléphone 2', 'address' => 'Adresse',
        'address_delivery' => 'Adresse livraison', 'city' => 'Ville', 'country' => 'Pays', 'matfiscal' => 'Matricule fiscal',
        'bank_no' => 'Compte bancaire', 'risque' => 'Risque',
    ];

    // ───────────────────────── outils de texte ─────────────────────────

    /** Clé de comparaison d'un nom : minuscules, sans accents latins, sans ponctuation, espaces simples. */
    public static function nameKey($s)
    {
        $s = mb_strtolower(trim((string) $s), 'UTF-8');
        $s = strtr($s, [
            'à' => 'a', 'â' => 'a', 'ä' => 'a', 'á' => 'a', 'ã' => 'a', 'å' => 'a', 'ç' => 'c',
            'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e', 'í' => 'i', 'ì' => 'i', 'î' => 'i', 'ï' => 'i',
            'ñ' => 'n', 'ó' => 'o', 'ò' => 'o', 'ô' => 'o', 'ö' => 'o', 'õ' => 'o', 'ú' => 'u', 'ù' => 'u',
            'û' => 'u', 'ü' => 'u', 'ý' => 'y', 'ÿ' => 'y', 'œ' => 'oe', 'æ' => 'ae', '’' => "'",
        ]);
        $s = preg_replace('/[^\p{L}\p{N}]+/u', ' ', $s);
        return trim($s);
    }

    private static function headerKey($s)
    {
        $s = preg_replace('/^\xEF\xBB\xBF/', '', (string) $s);
        $s = preg_replace('/\([^)]*\)/u', ' ', $s);           // « Plafond (€) » → « Plafond »
        $s = str_replace('*', ' ', $s);                        // « Nom* »
        return str_replace(' ', '_', self::nameKey($s));
    }

    /** Cellule → texte propre, ou null si vide ('-' = vide, comme dans l'export). */
    private static function cell($v)
    {
        if ($v === null) return null;
        if (is_bool($v)) return $v ? '1' : '0';
        if (is_float($v) || is_int($v)) {
            $v = (is_float($v) && floor($v) == $v && abs($v) < 1e15) ? (string) (int) $v : (string) $v;
        }
        $v = trim(preg_replace('/\s+/u', ' ', str_replace("\xC2\xA0", ' ', (string) $v)));
        if ($v === '' || $v === '-') return null;
        return $v;
    }

    private static function number($v)
    {
        if ($v === null) return 0.0;
        $s = str_replace([' ', "\xC2\xA0", '€', 'EUR', 'eur'], '', (string) $v);
        if (strpos($s, ',') !== false && strpos($s, '.') !== false) {
            // 1.234,56 ou 1,234.56 : le dernier séparateur est la décimale
            $s = strrpos($s, ',') > strrpos($s, '.') ? str_replace(['.', ','], ['', '.'], $s) : str_replace(',', '', $s);
        } else {
            $s = str_replace(',', '.', $s);
        }
        return is_numeric($s) ? (float) $s : null;
    }

    private static function typeOf($v)
    {
        $k = self::nameKey($v);
        if ($k === '') return null;
        if (in_array($k, ['particulier', 'part', 'p', 'individuel'], true)) return 'particulier';
        if (in_array($k, ['jobber', 'job'], true)) return 'jobber';
        if (in_array($k, ['professionnel', 'pro', 'professionel', 'societe', 'entreprise'], true)) return 'professionnel';
        return false;
    }

    // ───────────────────────── lecture du fichier ─────────────────────────

    /** @return array lignes brutes de la première feuille */
    public static function readRows(UploadedFile $file)
    {
        $ext = strtolower($file->getClientOriginalExtension());
        $delimiter = ',';
        $encoding  = 'UTF-8';
        if ($ext === 'csv') {
            $sample = (string) @file_get_contents($file->getRealPath(), false, null, 0, 20000);
            $firstLine = (string) strtok($sample, "\n");
            $delimiter = substr_count($firstLine, ';') >= substr_count($firstLine, ',') && substr_count($firstLine, ';') > 0 ? ';'
                : (substr_count($firstLine, "\t") > substr_count($firstLine, ',') ? "\t" : ',');
            // l'échantillon peut couper un caractère en deux : on retire les derniers octets avant de tester
            $test = strlen($sample) >= 20000 ? substr($sample, 0, -4) : $sample;
            if ($test !== '' && !mb_check_encoding($test, 'UTF-8')) $encoding = 'Windows-1252';
        }
        $sheets = Excel::toArray(new CustomersRawImport($delimiter, $encoding), $file);
        return isset($sheets[0]) ? $sheets[0] : [];
    }

    // ───────────────────────── analyse (sans accès base) ─────────────────────────

    /**
     * @param array $rows  lignes brutes (la 1re non vide qui contient « Nom » = en-têtes)
     * @param array $ctx   ['names' => [clé => code client existant], 'codes' => [code => true],
     *                      'tva' => [clé => id], 'discount' => [...], 'mode' => [...], 'term' => [...]]
     * @param array $defaults ['tva_group_id','discount_group_id','payment_mode_id','payment_term_id']
     */
    public function plan(array $rows, array $ctx, array $defaults)
    {
        // 1) en-têtes
        $map = [];
        $headerAt = null;
        $limit = min(count($rows), 10);
        for ($i = 0; $i < $limit; $i++) {
            $m = [];
            foreach ((array) $rows[$i] as $col => $h) {
                $key = self::headerKey($h);
                if ($key === '') continue;
                foreach (self::$ALIASES as $field => $names) {
                    if (!isset($m[$field]) && in_array($key, $names, true)) { $m[$field] = $col; break; }
                }
            }
            if (isset($m['name'])) { $map = $m; $headerAt = $i; break; }
        }
        if ($headerAt === null) {
            throw new \RuntimeException('Colonne « Nom » introuvable. La première ligne du fichier doit contenir les en-têtes (voir le modèle à télécharger).');
        }

        $plan = ['to_create' => [], 'skipped' => [], 'errors' => [], 'warnings' => [], 'total' => 0,
                 'columns' => array_keys($map), 'ignored_columns' => []];

        $seen = [];
        $taken = isset($ctx['codes']) ? $ctx['codes'] : [];
        $count = 0;

        for ($i = $headerAt + 1; $i < count($rows); $i++) {
            $raw = (array) $rows[$i];
            $vals = [];
            foreach ($map as $field => $col) $vals[$field] = self::cell(isset($raw[$col]) ? $raw[$col] : null);
            $empty = true;
            foreach ($raw as $c) { if (self::cell($c) !== null) { $empty = false; break; } }
            if ($empty) continue;

            $line = $i + 1;
            $plan['total']++;
            if (++$count > self::MAX_ROWS) {
                throw new \RuntimeException('Fichier trop volumineux : ' . self::MAX_ROWS . ' lignes maximum par import.');
            }

            $name = $vals['name'];
            if ($name === null) { $plan['errors'][] = ['line' => $line, 'name' => '', 'message' => 'Nom manquant']; continue; }
            if (mb_strlen($name, 'UTF-8') > 255) { $plan['errors'][] = ['line' => $line, 'name' => mb_substr($name, 0, 60, 'UTF-8') . '…', 'message' => 'Nom trop long (255 caractères maximum)']; continue; }

            $key = self::nameKey($name);
            if ($key === '') { $plan['errors'][] = ['line' => $line, 'name' => $name, 'message' => 'Nom invalide (aucune lettre ni chiffre)']; continue; }

            if (isset($ctx['names'][$key])) {
                $plan['skipped'][] = ['line' => $line, 'name' => $name, 'reason' => 'db', 'detail' => 'Existe déjà : ' . $ctx['names'][$key]];
                continue;
            }
            if (isset($seen[$key])) {
                $plan['skipped'][] = ['line' => $line, 'name' => $name, 'reason' => 'file', 'detail' => 'Déjà présent à la ligne ' . $seen[$key]];
                continue;
            }
            $seen[$key] = $line;

            $warn = [];
            $row = ['name' => $name];

            foreach (self::$MAXLEN as $f => $max) {
                if ($f === 'name') continue;
                $v = isset($vals[$f]) ? $vals[$f] : null;
                if ($v !== null && mb_strlen($v, 'UTF-8') > $max) {
                    $warn[] = self::$LABELS[$f] . ' coupé à ' . $max . ' caractères';
                    $v = mb_substr($v, 0, $max, 'UTF-8');
                }
                $row[$f] = $v;
            }
            if ($row['email'] !== null && !filter_var($row['email'], FILTER_VALIDATE_EMAIL)) {
                $warn[] = 'Email invalide ignoré (' . $row['email'] . ')';
                $row['email'] = null;
            }

            $t = isset($vals['type']) ? self::typeOf($vals['type']) : null;
            if ($t === false) { $warn[] = 'Type « ' . $vals['type'] . ' » inconnu : particulier'; $t = null; }
            $row['type'] = $t ?: 'particulier';

            $p = isset($vals['plafond']) ? self::number($vals['plafond']) : 0.0;
            if ($p === null) { $warn[] = 'Plafond illisible : 0'; $p = 0.0; }
            $row['plafond'] = max(0, round($p, 2));

            // groupes : valeur du fichier si elle existe en base, sinon valeur par défaut choisie dans la fenêtre
            $lookups = [
                'tva'      => ['tva_group_id', 'Groupe TVA', 'tva_group_id'],
                'discount' => ['discount_group_id', 'Groupe remise', 'discount_group_id'],
                'mode'     => ['payment_mode_id', 'Mode de paiement', 'payment_mode_id'],
                'term'     => ['payment_term_id', 'Condition de paiement', 'payment_term_id'],
            ];
            foreach ($lookups as $f => $info) {
                $col = $info[0];
                $row[$col] = isset($defaults[$info[2]]) ? $defaults[$info[2]] : null;
                $v = isset($vals[$f]) ? $vals[$f] : null;
                if ($v === null) continue;
                $found = $this->lookup(isset($ctx[$f]) ? $ctx[$f] : [], $v);
                if ($found !== null) $row[$col] = $found;
                else $warn[] = $info[1] . ' « ' . $v . ' » inconnu : valeur par défaut utilisée';
            }

            $row['_line'] = $line;
            $plan['to_create'][] = $row;
            foreach ($warn as $w) $plan['warnings'][] = ['line' => $line, 'name' => $name, 'message' => $w];
        }

        // colonnes du fichier que l'import ne connaît pas (information)
        $known = [];
        foreach (self::$ALIASES as $names) foreach ($names as $n) $known[$n] = true;
        foreach ((array) $rows[$headerAt] as $h) {
            $k = self::headerKey($h);
            if ($k !== '' && !isset($known[$k]) && !in_array($k, ['code', 'code_client', 'solde', 'statut', 'nb_vehicules'], true)) $plan['ignored_columns'][] = trim((string) $h);
            if (in_array($k, ['code', 'code_client'], true)) $plan['code_ignored'] = true;
        }
        return $plan;
    }

    private function lookup(array $index, $value)
    {
        $k = self::nameKey($value);
        if (isset($index[$k])) return $index[$k];
        // « Standard (20%) » → « standard »
        $k2 = self::nameKey(preg_replace('/\s*\([^)]*\)\s*$/u', '', $value));
        if ($k2 !== '' && isset($index[$k2])) return $index[$k2];
        return null;
    }

    // ───────────────────────── base de données ─────────────────────────

    /** Contexte lu en base : noms existants, codes pris, groupes. */
    public function loadContext()
    {
        $ctx = ['names' => [], 'codes' => [], 'tva' => [], 'discount' => [], 'mode' => [], 'term' => []];
        foreach (DB::table('customers')->select('code', 'name')->get() as $c) {
            $k = self::nameKey($c->name);
            if ($k !== '' && !isset($ctx['names'][$k])) $ctx['names'][$k] = $c->code;
            $ctx['codes'][$c->code] = true;
        }
        foreach (DB::table('tva_groups')->get() as $g) {
            $ctx['tva'][self::nameKey($g->name)] = $g->id;
            if (!empty($g->code)) $ctx['tva'][self::nameKey($g->code)] = $g->id;
        }
        foreach (DB::table('discount_groups')->where('type', 'client')->get() as $g) $ctx['discount'][self::nameKey($g->name)] = $g->id;
        foreach (DB::table('payment_modes')->where('type', 'encaissement')->get() as $g) $ctx['mode'][self::nameKey($g->name)] = $g->id;
        foreach (DB::table('payment_terms')->get() as $g) {
            $ctx['term'][self::nameKey($g->label)] = $g->id;
            if (!isset($ctx['term'][(string) $g->days])) $ctx['term'][self::nameKey((string) $g->days)] = $g->id;   // « 30 » = 30 jours
        }
        return $ctx;
    }

    /** Code suivant de la souche, en sautant les codes déjà utilisés. */
    private function nextCode($souche, &$n, array &$taken)
    {
        do {
            $n++;
            $code = ($souche->prefix ?? '') . ($souche->suffix ?? '') . str_pad((string) $n, (int) $souche->number_length, '0', STR_PAD_LEFT);
        } while (isset($taken[$code]));
        $taken[$code] = true;
        return $code;
    }

    /**
     * Analyse (commit = false) ou import réel (commit = true).
     * Retourne le plan enrichi : to_create[].code, first_code, last_code, created.
     */
    public function process(array $rows, array $defaults, $commit)
    {
        if (!$commit) {
            $souche = Souche::where('type', 'client')->first();
            if (!$souche) throw new \RuntimeException('Souche « client » manquante : créez-la dans Paramètres → Souches avant d\'importer.');
            $ctx  = $this->loadContext();
            $plan = $this->plan($rows, $ctx, $defaults);
            $this->assignCodes($plan, $souche, $ctx['codes']);
            $plan['created'] = 0;
            return $plan;
        }

        return DB::transaction(function () use ($rows, $defaults) {
            // verrou : personne d'autre ne peut prendre un numéro pendant l'import
            $souche = Souche::where('type', 'client')->lockForUpdate()->first();
            if (!$souche) throw new \RuntimeException('Souche « client » manquante : créez-la dans Paramètres → Souches avant d\'importer.');

            $ctx  = $this->loadContext();
            $plan = $this->plan($rows, $ctx, $defaults);
            $last = $this->assignCodes($plan, $souche, $ctx['codes']);

            $now = date('Y-m-d H:i:s');
            $batch = [];
            foreach ($plan['to_create'] as $r) {
                unset($r['_line']);
                $r['solde'] = 0;
                $r['blocked'] = 0;
                $r['created_at'] = $now;
                $r['updated_at'] = $now;
                $batch[] = $r;
            }
            foreach (array_chunk($batch, 300) as $chunk) DB::table('customers')->insert($chunk);

            if ($plan['to_create']) {
                $souche->last_number = $last;
                $souche->save();
            }
            $plan['created'] = count($plan['to_create']);
            return $plan;
        });
    }

    private function assignCodes(array &$plan, $souche, array $taken)
    {
        $n = (int) $souche->last_number;
        foreach ($plan['to_create'] as $i => $r) {
            $plan['to_create'][$i]['code'] = $this->nextCode($souche, $n, $taken);
        }
        $c = $plan['to_create'];
        $plan['first_code'] = $c ? $c[0]['code'] : null;
        $plan['last_code']  = $c ? $c[count($c) - 1]['code'] : null;
        return $n;
    }
}
