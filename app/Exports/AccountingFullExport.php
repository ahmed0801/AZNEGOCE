<?php

namespace App\Exports;

use App\Services\AccountingEntries;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Shared\Date as XlDate;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/** Export comptable complet (Excel) : Résumé, Écritures, TVA, Anomalies. Les montants sont de vrais nombres. */
class AccountingFullExport implements WithMultipleSheets
{
    protected $p; protected $res; protected $names;

    public function __construct(array $p, array $res, array $journalNames)
    {
        $this->p = $p; $this->res = $res; $this->names = $journalNames;
    }

    public function sheets(): array
    {
        $e = $this->res['entries'];
        return [
            new AccountingSummarySheet($this->p, $this->res, $this->names),
            new AccountingEntriesSheet($e, $this->names),
            new AccountingVatSheet(AccountingEntries::vatSummary($this->res['vat'])),
            new AccountingAnomaliesSheet($this->res['anomalies']),
        ];
    }
}

abstract class AccountingBaseSheet implements FromArray, WithHeadings, WithTitle, WithStyles, ShouldAutoSize
{
    public function styles(Worksheet $sheet)
    {
        return [1 => ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']], 'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1F4E79']]]];
    }
}

class AccountingSummarySheet extends AccountingBaseSheet
{
    protected $p; protected $res; protected $names;
    public function __construct($p, $res, $names) { $this->p = $p; $this->res = $res; $this->names = $names; }
    public function title(): string { return 'Résumé'; }
    public function headings(): array { return ['Journal', 'Libellé du journal', 'Pièces', 'Lignes', 'Total débit', 'Total crédit']; }
    public function array(): array
    {
        $rows = [];
        $td = 0; $tc = 0;
        foreach (AccountingEntries::journalTotals($this->res['entries']) as $j => $t) {
            $rows[] = [$j, isset($this->names[$j]) ? $this->names[$j] : $j, $t['pieces'], $t['lines'], $t['debit'] / 100, $t['credit'] / 100];
            $td += $t['debit']; $tc += $t['credit'];
        }
        $rows[] = ['TOTAL', '', '', '', $td / 100, $tc / 100];
        $rows[] = [];
        $rows[] = ['Période', Carbon::parse($this->p['from'])->format('d/m/Y') . ' au ' . Carbon::parse($this->p['to'])->format('d/m/Y')];
        $rows[] = ['Règlements', $this->p['validated_only'] ? 'validés comptablement uniquement' : 'tous les règlements'];
        $rows[] = ['Pièces en brouillon ignorées', $this->res['skipped']['brouillon']];
        $rows[] = ['Écart débit - crédit', ($td - $tc) / 100];
        $erreurs = 0; $att = 0;
        foreach ($this->res['anomalies'] as $a) { if ($a['level'] === 'erreur') $erreurs++; elseif ($a['level'] === 'attention') $att++; }
        $rows[] = ['Anomalies (erreurs / attentions)', $erreurs . ' / ' . $att . ' — voir la feuille « Anomalies »'];
        $rows[] = ['Généré le', Carbon::now()->format('d/m/Y H:i')];
        return $rows;
    }
}

class AccountingEntriesSheet extends AccountingBaseSheet implements WithColumnFormatting, WithEvents
{
    protected $entries; protected $names;
    public function __construct($entries, $names) { $this->entries = $entries; $this->names = $names; }
    public function title(): string { return 'Écritures'; }
    public function headings(): array { return ['Journal', 'Date', 'Pièce', 'Compte', 'Auxiliaire', 'Libellé', 'Débit', 'Crédit']; }
    public function array(): array
    {
        $rows = [];
        foreach ($this->entries as $e) {
            $rows[] = [$e['journal'], XlDate::PHPToExcel(strtotime($e['date'] . ' 12:00:00')), $e['piece'], (string) $e['account'], $e['aux'], $e['label'],
                $e['debit'] ? $e['debit'] / 100 : null, $e['credit'] ? $e['credit'] / 100 : null];
        }
        return $rows;
    }
    public function columnFormats(): array
    {
        return ['B' => NumberFormat::FORMAT_DATE_DDMMYYYY, 'G' => '#,##0.00', 'H' => '#,##0.00', 'D' => NumberFormat::FORMAT_TEXT];
    }
    public function registerEvents(): array
    {
        return [AfterSheet::class => function (AfterSheet $event) {
            $s = $event->sheet->getDelegate();
            $last = max(2, count($this->entries) + 1);
            $s->setAutoFilter('A1:H' . $last);
            $s->freezePane('A2');
        }];
    }
}

class AccountingVatSheet extends AccountingBaseSheet implements WithColumnFormatting
{
    protected $rows;
    public function __construct($rows) { $this->rows = $rows; }
    public function title(): string { return 'TVA par taux'; }
    public function headings(): array { return ['Mois', 'TVA', 'Taux (%)', 'Base HT', 'Montant TVA']; }
    public function array(): array
    {
        $out = []; $tot = ['collectée' => 0, 'déductible' => 0];
        foreach ($this->rows as $r) {
            $out[] = [$r['period'], $r['side'], (float) $r['rate'], $r['base'] / 100, $r['vat'] / 100];
            $tot[$r['side']] += $r['vat'];
        }
        $out[] = [];
        $out[] = ['TVA collectée (période)', '', '', '', $tot['collectée'] / 100];
        $out[] = ['TVA déductible (période)', '', '', '', $tot['déductible'] / 100];
        $out[] = ['TVA à décaisser (+) / crédit de TVA (-)', '', '', '', ($tot['collectée'] - $tot['déductible']) / 100];
        $out[] = ['Calculée sur les dates de facture (TVA sur les débits), hors règlements.'];
        return $out;
    }
    public function columnFormats(): array { return ['D' => '#,##0.00', 'E' => '#,##0.00']; }
}

class AccountingAnomaliesSheet extends AccountingBaseSheet
{
    protected $rows;
    public function __construct($rows) { $this->rows = $rows; }
    public function title(): string { return 'Anomalies'; }
    public function headings(): array { return ['Niveau', 'Pièce', 'Détail']; }
    public function array(): array
    {
        $out = [];
        foreach ($this->rows as $a) $out[] = [$a['level'], $a['doc'], $a['msg']];
        if (!$out) $out[] = ['', '', 'Aucune anomalie.'];
        return $out;
    }
}
