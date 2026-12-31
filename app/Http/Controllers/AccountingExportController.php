<?php

namespace App\Http\Controllers;

use App\Exports\AccountingFullExport;
use App\Services\AccountingEntries;
use App\Services\AppSettings;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

/**
 * Export comptable complet : ventes, avoirs, achats, règlements (banque / caisse), transferts, TVA par taux.
 * Formats : Excel (plusieurs feuilles), CSV, FEC. Lecture seule : rien n'est modifié en base.
 * Accès par autorisations (accounting_export / accounting_vat, cochées par défaut) ; réglages des comptes : admin / master.
 */
class AccountingExportController extends Controller
{
    /** $perm : accounting_export (export), accounting_vat (aide TVA). $adminOnly : réglages des comptes = admin / master en plus. */
    private function guard($perm = 'accounting_export', $adminOnly = false)
    {
        $u = auth()->user();
        if (!$u || !method_exists($u, 'hasPermission') || !$u->hasPermission($perm)) {
            abort(403, 'Vous n\'avez pas l\'autorisation requise pour cette page.');
        }
        if ($adminOnly && (!method_exists($u, 'canManageUsers') || !$u->canManageUsers())) {
            abort(403, 'Réservé aux administrateurs.');
        }
    }

    private function settings()
    {
        $stored = [];
        foreach (array_keys(AccountingEntries::defaults()) as $k) {
            $v = AppSettings::get($k, null);
            if ($v !== null) $stored[$k] = $v;
        }
        return AccountingEntries::config($stored);
    }

    private function period(Request $request)
    {
        $v = validator($request->all(), [
            'date_from' => 'required|date', 'date_to' => 'required|date|after_or_equal:date_from',
            'include' => 'nullable|array', 'include.*' => 'in:sales,purchases,payments,transfers',
        ]);
        if ($v->fails()) return [null, $v->errors()->first()];
        $from = Carbon::parse($request->input('date_from'))->toDateString();
        $to = Carbon::parse($request->input('date_to'))->toDateString();
        if (Carbon::parse($from)->diffInDays(Carbon::parse($to)) > 740) return [null, 'Période trop longue (2 ans maximum par export).'];
        $inc = $request->input('include');
        if (!$inc) $inc = ['sales', 'purchases', 'payments', 'transfers'];
        return [['from' => $from, 'to' => $to, 'include' => array_values($inc), 'validated_only' => $request->boolean('validated_only')], null];
    }

    /** Pièces validées d'une table (+ leurs lignes) sous la forme attendue par AccountingEntries::document(). */
    private function docs($table, $dateCol, $tiersTable, $tiersCol, $linesTable, $linesFk, array $lineCols, $from, $to, array &$skipped)
    {
        $rows = DB::table($table . ' as d')->leftJoin($tiersTable . ' as t', 't.id', '=', 'd.' . $tiersCol)
            ->whereDate('d.' . $dateCol, '>=', $from)->whereDate('d.' . $dateCol, '<=', $to)
            ->select('d.id', 'd.numdoc', 'd.' . $dateCol . ' as dt', 'd.status', 'd.total_ht', 'd.total_ttc', 'd.tva_rate', 't.code as tcode', 't.name as tname')
            ->orderBy('d.' . $dateCol)->orderBy('d.id')->get();
        $out = []; $ids = [];
        foreach ($rows as $r) {
            if ($r->status !== 'validée') { $skipped[$r->status === 'brouillon' ? 'brouillon' : 'autre']++; continue; }
            $out[$r->id] = ['id' => $r->id, 'numdoc' => $r->numdoc, 'date' => substr((string) $r->dt, 0, 10), 'tiers_code' => (string) $r->tcode, 'tiers_name' => (string) $r->tname,
                'ht' => (float) $r->total_ht, 'ttc' => (float) $r->total_ttc, 'rate' => $r->tva_rate, 'lines' => []];
            $ids[] = $r->id;
        }
        foreach (array_chunk($ids, 500) as $chunk) {
            $sel = [$linesFk . ' as fk', $lineCols['ht'] . ' as l_ht'];
            if (!empty($lineCols['ttc'])) $sel[] = $lineCols['ttc'] . ' as l_ttc';
            if (!empty($lineCols['rate'])) $sel[] = $lineCols['rate'] . ' as l_rate';
            foreach (DB::table($linesTable)->whereIn($linesFk, $chunk)->select($sel)->get() as $l) {
                $out[$l->fk]['lines'][] = ['ht' => (float) $l->l_ht, 'ttc' => isset($l->l_ttc) ? (float) $l->l_ttc : null, 'rate' => isset($l->l_rate) ? (float) $l->l_rate : null];
            }
        }
        return array_values($out);
    }

    /** Lit la base pour la période et retourne le jeu de données attendu par AccountingEntries::generate(). */
    private function load(array $p, array &$skipped)
    {
        $from = $p['from']; $to = $p['to']; $inc = $p['include'];
        $in = ['include' => $inc, 'sale_invoice' => [], 'sale_note' => [], 'purchase_invoice' => [], 'purchase_note' => [], 'payments' => [], 'transfers' => [],
            'modes' => [], 'accounts' => [], 'customers' => [], 'suppliers' => []];
        $in['known_rates'] = DB::table('tva_groups')->pluck('rate')->map(function ($r) { return (float) $r; })->all();

        if (in_array('sales', $inc, true)) {
            $in['sale_invoice'] = $this->docs('invoices', 'invoice_date', 'customers', 'customer_id', 'invoice_lines', 'invoice_id', ['ht' => 'total_ligne_ht', 'ttc' => 'total_ligne_ttc'], $from, $to, $skipped);
            $in['sale_note'] = $this->docs('sales_notes', 'note_date', 'customers', 'customer_id', 'sales_note_lines', 'sales_note_id', ['ht' => 'total_ligne_ht', 'ttc' => 'total_ligne_ttc'], $from, $to, $skipped);
        }
        if (in_array('purchases', $inc, true)) {
            $in['purchase_invoice'] = $this->docs('purchase_invoices', 'invoice_date', 'suppliers', 'supplier_id', 'purchase_invoice_lines', 'purchase_invoice_id', ['ht' => 'total_ligne_ht', 'rate' => 'tva'], $from, $to, $skipped);
            $in['purchase_note'] = $this->docs('purchase_notes', 'note_date', 'suppliers', 'supplier_id', 'purchase_note_lines', 'purchase_note_id', ['ht' => 'total_ligne_ht', 'rate' => 'tva'], $from, $to, $skipped);
        }

        foreach (DB::table('general_accounts')->get(['id', 'account_number', 'name']) as $a) $in['accounts'][$a->id] = ['number' => (string) $a->account_number, 'name' => (string) $a->name];
        foreach (DB::table('payment_modes')->get() as $m) $in['modes'][$m->name] = ['type' => (string) $m->type, 'debit_account_id' => $m->debit_account_id, 'credit_account_id' => $m->credit_account_id];

        if (in_array('payments', $inc, true)) {
            $q = DB::table('payments')->whereDate('payment_date', '>=', $from)->whereDate('payment_date', '<=', $to)->orderBy('payment_date')->orderBy('id');
            if ($p['validated_only']) $q->where('validation_comptable', 'validé');
            $cids = []; $sids = [];
            foreach ($q->get(['id', 'payment_date', 'amount', 'payment_mode', 'account_id', 'customer_id', 'supplier_id', 'lettrage_code', 'reference']) as $r) {
                $in['payments'][] = ['id' => $r->id, 'date' => substr((string) $r->payment_date, 0, 10), 'amount' => (float) $r->amount, 'mode' => (string) $r->payment_mode, 'account_id' => $r->account_id,
                    'customer_id' => $r->customer_id, 'supplier_id' => $r->supplier_id, 'lettrage_code' => $r->lettrage_code, 'reference' => $r->reference];
                if ($r->customer_id) $cids[$r->customer_id] = 1;
                if ($r->supplier_id) $sids[$r->supplier_id] = 1;
            }
            foreach (array_chunk(array_keys($cids), 500) as $ch) foreach (DB::table('customers')->whereIn('id', $ch)->get(['id', 'code', 'name']) as $c) $in['customers'][$c->id] = ['code' => (string) $c->code, 'name' => (string) $c->name];
            foreach (array_chunk(array_keys($sids), 500) as $ch) foreach (DB::table('suppliers')->whereIn('id', $ch)->get(['id', 'code', 'name']) as $c) $in['suppliers'][$c->id] = ['code' => (string) $c->code, 'name' => (string) $c->name];
        }
        if (in_array('transfers', $inc, true)) {
            foreach (DB::table('account_transfers')->whereDate('transfer_date', '>=', $from)->whereDate('transfer_date', '<=', $to)->orderBy('transfer_date')->get() as $t) {
                $in['transfers'][] = ['id' => $t->id, 'date' => substr((string) $t->transfer_date, 0, 10), 'amount' => (float) $t->amount, 'from' => $t->from_account_id, 'to' => $t->to_account_id, 'reference' => $t->reference];
            }
        }
        return $in;
    }

    private function compute(array $p)
    {
        @set_time_limit(0);
        @ini_set('memory_limit', '1024M');
        $skipped = ['brouillon' => 0, 'autre' => 0];
        $cfg = $this->settings();
        $in = $this->load($p, $skipped);
        $res = AccountingEntries::generate($in, $cfg);
        $res['skipped'] = $skipped;
        $res['cfg'] = $cfg;
        $res['accounts'] = $in['accounts'];
        return $res;
    }

    public function index(Request $request)
    {
        $this->guard();
        $cfg = $this->settings();
        $last = Carbon::now()->subMonthNoOverflow();
        $form = [
            'date_from' => $request->input('date_from', $last->copy()->startOfMonth()->toDateString()),
            'date_to' => $request->input('date_to', $last->copy()->endOfMonth()->toDateString()),
            'include' => $request->has('date_from') ? (array) $request->input('include', []) : ['sales', 'payments'],
            'validated_only' => $request->has('date_from') ? $request->boolean('validated_only') : false,
        ];
        $data = ['cfg' => $cfg, 'form' => $form, 'result' => null, 'error' => null];

        if ($request->boolean('preview')) {
            list($p, $err) = $this->period($request);
            if ($err) $data['error'] = $err;
            else {
                $res = $this->compute($p);
                $data['result'] = [
                    'journals' => AccountingEntries::journalTotals($res['entries']),
                    'vat' => AccountingEntries::vatSummary($res['vat']),
                    'anomalies' => $res['anomalies'],
                    'skipped' => $res['skipped'],
                    'lines' => count($res['entries']),
                ];
            }
        }
        return view('accounting.export', $data);
    }

    public function download(Request $request)
    {
        $this->guard();
        list($p, $err) = $this->period($request);
        if ($err) return redirect()->route('accexport.index')->with('error', $err);
        $format = $request->input('format', 'xlsx');
        if (!in_array($format, ['xlsx', 'csv', 'fec'], true)) $format = 'xlsx';

        $res = $this->compute($p);
        $cfg = $res['cfg'];
        $stamp = str_replace('-', '', $p['from']) . '_' . str_replace('-', '', $p['to']);

        $journalNames = [$cfg['acc_j_sales'] => 'Journal des ventes', $cfg['acc_j_purchases'] => 'Journal des achats', $cfg['acc_j_bank'] => 'Journal de banque',
            $cfg['acc_j_cash'] => 'Journal de caisse', $cfg['acc_j_misc'] => 'Opérations diverses'];

        if ($format === 'fec') {
            $names = [];
            foreach ($res['accounts'] as $a) $names[$a['number']] = $a['name'];
            $names[$cfg['acc_customer_account']] = 'Clients';
            $names[$cfg['acc_supplier_account']] = 'Fournisseurs';
            $names[$cfg['acc_sales_account']] = 'Ventes';
            $names[$cfg['acc_sales_vat_account']] = 'TVA collectée';
            $names[$cfg['acc_purchase_account']] = 'Achats';
            $names[$cfg['acc_purchase_vat_account']] = 'TVA déductible';
            $names[$cfg['acc_suspense_account']] = 'Compte d\'attente';
            $siren = preg_replace('/\D/', '', (string) $cfg['acc_siren']);
            if (strlen($siren) !== 9) $siren = '000000000';
            $body = AccountingEntries::fec($res['entries'], $journalNames, $names);
            return response($body, 200, [
                'Content-Type' => 'text/plain; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="' . $siren . 'FEC' . str_replace('-', '', $p['to']) . '.txt"',
            ]);
        }

        if ($format === 'csv') {
            $out = "\xEF\xBB\xBF" . implode(';', ['Journal', 'Date', 'Piece', 'Compte', 'Auxiliaire', 'Libelle', 'Debit', 'Credit']) . "\r\n";
            foreach ($res['entries'] as $e) {
                $out .= implode(';', [
                    $e['journal'], Carbon::parse($e['date'])->format('d/m/Y'), $this->csv($e['piece']), $this->csv($e['account']), $this->csv($e['aux']), $this->csv($e['label']),
                    number_format($e['debit'] / 100, 2, ',', ''), number_format($e['credit'] / 100, 2, ',', ''),
                ]) . "\r\n";
            }
            return response($out, 200, [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="ecritures_' . $stamp . '.csv"',
            ]);
        }

        return Excel::download(new AccountingFullExport($p, $res, $journalNames), 'export_comptable_' . $stamp . '.xlsx');
    }

    // ───────────── Aide à la déclaration de TVA ─────────────

    private function vatData(Request $request)
    {
        $v = validator($request->all(), ['date_from' => 'required|date', 'date_to' => 'required|date|after_or_equal:date_from']);
        if ($v->fails()) return [null, $v->errors()->first()];
        $from = Carbon::parse($request->input('date_from'))->toDateString();
        $to = Carbon::parse($request->input('date_to'))->toDateString();
        if (Carbon::parse($from)->diffInDays(Carbon::parse($to)) > 400) return [null, 'Période trop longue (13 mois maximum).'];
        $res = $this->compute(['from' => $from, 'to' => $to, 'include' => ['sales', 'purchases'], 'validated_only' => false]);

        $known = [];
        foreach (DB::table('tva_groups')->pluck('rate') as $r) $known[AccountingEntries::rk($r)] = 1;
        $byRate = ['collectée' => [], 'déductible' => []]; $byMonth = [];
        $tot = ['collectée' => 0, 'déductible' => 0]; $unusual = []; $doubtful = []; $docs = [];
        foreach ($res['vat'] as $row) {
            $k = AccountingEntries::rk($row['rate']);
            if (!isset($byRate[$row['side']][$k])) $byRate[$row['side']][$k] = ['rate' => $row['rate'], 'base' => 0, 'vat' => 0];
            $byRate[$row['side']][$k]['base'] += $row['base']; $byRate[$row['side']][$k]['vat'] += $row['vat'];
            $mk = $row['period'] . '|' . $row['side'];
            if (!isset($byMonth[$mk])) $byMonth[$mk] = ['period' => $row['period'], 'side' => $row['side'], 'vat' => 0, 'base' => 0];
            $byMonth[$mk]['vat'] += $row['vat']; $byMonth[$mk]['base'] += $row['base'];
            $tot[$row['side']] += $row['vat'];
            $docs[$row['kind'] . '|' . $row['doc']] = 1;
            if ($known && !isset($known[$k])) $unusual[$row['kind'] . ' ' . $row['doc'] . ' (' . rtrim(rtrim($k, '0'), '.') . ' %)'] = 1;
            if (!empty($row['split_warn'])) $doubtful[$row['kind'] . ' ' . $row['doc']] = 1;
        }
        foreach ($byRate as $s => $rows) ksort($byRate[$s], SORT_NUMERIC);
        ksort($byMonth);
        $warn = [];
        foreach ($res['anomalies'] as $a) if ($a['level'] !== 'info') $warn[] = $a;
        return [[
            'from' => $from, 'to' => $to, 'by_rate' => $byRate, 'by_month' => array_values($byMonth), 'tot' => $tot, 'docs' => count($docs),
            'unusual' => array_keys($unusual), 'doubtful' => array_keys($doubtful), 'warn' => $warn, 'skipped' => $res['skipped'], 'vat_rows' => $res['vat'],
        ], null];
    }

    public function vat(Request $request)
    {
        $this->guard('accounting_vat');
        $last = Carbon::now()->subMonthNoOverflow();
        $form = [
            'date_from' => $request->input('date_from', $last->copy()->startOfMonth()->toDateString()),
            'date_to' => $request->input('date_to', $last->copy()->endOfMonth()->toDateString()),
        ];
        $data = ['form' => $form, 'r' => null, 'error' => null];
        if ($request->boolean('go')) {
            list($r, $err) = $this->vatData($request);
            if ($err) $data['error'] = $err; else { unset($r['vat_rows']); $data['r'] = $r; }
        }
        $q = Carbon::now()->subQuarterNoOverflow();
        $data['quick'] = [
            'Mois dernier' => [$last->copy()->startOfMonth()->toDateString(), $last->copy()->endOfMonth()->toDateString()],
            'Ce mois' => [Carbon::now()->startOfMonth()->toDateString(), Carbon::now()->endOfMonth()->toDateString()],
            'Trimestre dernier' => [$q->copy()->startOfQuarter()->toDateString(), $q->copy()->endOfQuarter()->toDateString()],
            'Année en cours' => [Carbon::now()->startOfYear()->toDateString(), Carbon::now()->endOfYear()->toDateString()],
        ];
        return view('accounting.vat', $data);
    }

    public function vatDownload(Request $request)
    {
        $this->guard('accounting_vat');
        list($r, $err) = $this->vatData($request);
        if ($err) return redirect()->route('accvat.index')->with('error', $err);
        return Excel::download(new \App\Exports\VatDetailExport($r), 'tva_' . str_replace('-', '', $r['from']) . '_' . str_replace('-', '', $r['to']) . '.xlsx');
    }

    /** Protège une cellule CSV (séparateur ; guillemets) et neutralise les formules (=, +, -, @ en tête). */
    private function csv($s)
    {
        $s = str_replace(["\r", "\n"], ' ', (string) $s);
        if ($s !== '' && in_array($s[0], ['=', '+', '@'], true)) $s = "'" . $s;
        if (strpos($s, ';') !== false || strpos($s, '"') !== false) $s = '"' . str_replace('"', '""', $s) . '"';
        return $s;
    }

    public function settingsSave(Request $request)
    {
        $this->guard('accounting_export', true);
        $acc = ['nullable', 'string', 'max:20', 'regex:/^[0-9A-Za-z._-]*$/'];
        $jr = ['nullable', 'string', 'max:6', 'regex:/^[0-9A-Za-z_-]*$/'];
        $rules = [];
        foreach (['acc_sales_account', 'acc_sales_vat_account', 'acc_customer_account', 'acc_purchase_account', 'acc_purchase_vat_account', 'acc_supplier_account', 'acc_suspense_account'] as $k) $rules[$k] = $acc;
        foreach (['acc_j_sales', 'acc_j_purchases', 'acc_j_bank', 'acc_j_cash', 'acc_j_misc'] as $k) $rules[$k] = $jr;
        $rules['acc_vat_map_sales'] = 'nullable|string|max:1000';
        $rules['acc_vat_map_purchase'] = 'nullable|string|max:1000';
        $rules['acc_siren'] = ['nullable', 'regex:/^[0-9 ]{0,14}$/'];
        $v = validator($request->all(), $rules);
        if ($v->fails()) return redirect()->route('accexport.index')->with('error', 'Réglages invalides : ' . $v->errors()->first())->withInput();

        $def = AccountingEntries::defaults();
        foreach (array_keys($def) as $k) {
            $val = trim((string) $request->input($k, ''));
            // vide = valeur par défaut (sauf les champs facultatifs)
            AppSettings::set($k, $val);
        }
        return redirect()->route('accexport.index')->with('success', 'Réglages comptables enregistrés.');
    }
}
