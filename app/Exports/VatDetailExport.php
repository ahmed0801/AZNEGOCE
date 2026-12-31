<?php

namespace App\Exports;

use App\Services\AccountingEntries;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Shared\Date as XlDate;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/** Aide TVA : feuille de synthèse (par taux) + détail pièce par pièce. Montants numériques. */
class VatDetailExport implements WithMultipleSheets
{
    protected $r;
    public function __construct(array $r) { $this->r = $r; }
    public function sheets(): array
    {
        return [new VatSynthesisSheet($this->r), new VatDocsSheet($this->r['vat_rows'])];
    }
}

class VatSynthesisSheet implements FromArray, WithHeadings, WithTitle, WithStyles, ShouldAutoSize, WithColumnFormatting
{
    protected $r;
    public function __construct($r) { $this->r = $r; }
    public function title(): string { return 'Synthèse'; }
    public function headings(): array { return ['TVA', 'Taux (%)', 'Base HT', 'Montant TVA']; }
    public function styles(Worksheet $sheet)
    {
        return [1 => ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']], 'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1F4E79']]]];
    }
    public function columnFormats(): array { return ['C' => '#,##0.00', 'D' => '#,##0.00']; }
    public function array(): array
    {
        $o = [];
        foreach (['collectée', 'déductible'] as $side) {
            foreach ($this->r['by_rate'][$side] as $g) $o[] = [ucfirst($side), (float) $g['rate'], $g['base'] / 100, $g['vat'] / 100];
            $o[] = ['Total ' . $side, '', '', $this->r['tot'][$side] / 100];
            $o[] = [];
        }
        $net = $this->r['tot']['collectée'] - $this->r['tot']['déductible'];
        $o[] = [$net >= 0 ? 'TVA à payer' : 'Crédit de TVA', '', '', abs($net) / 100];
        $o[] = [];
        $o[] = ['Période', Carbon::parse($this->r['from'])->format('d/m/Y') . ' au ' . Carbon::parse($this->r['to'])->format('d/m/Y')];
        $o[] = ['Base de calcul', 'Date des factures et avoirs validés (TVA sur les débits)'];
        return $o;
    }
}

class VatDocsSheet implements FromArray, WithHeadings, WithTitle, WithStyles, ShouldAutoSize, WithColumnFormatting
{
    protected $rows;
    public function __construct($rows) { $this->rows = $rows; }
    public function title(): string { return 'Détail pièces'; }
    public function headings(): array { return ['Date', 'Type', 'Pièce', 'Tiers', 'TVA', 'Taux (%)', 'Base HT', 'Montant TVA', 'Contrôle']; }
    public function styles(Worksheet $sheet)
    {
        return [1 => ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']], 'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1F4E79']]]];
    }
    public function columnFormats(): array { return ['A' => NumberFormat::FORMAT_DATE_DDMMYYYY, 'G' => '#,##0.00', 'H' => '#,##0.00']; }
    public function array(): array
    {
        $rows = $this->rows;
        usort($rows, function ($a, $b) { return strcmp($a['date'] . $a['doc'], $b['date'] . $b['doc']); });
        $o = [];
        foreach ($rows as $v) {
            $o[] = [XlDate::PHPToExcel(strtotime($v['date'] . ' 12:00:00')), $v['kind'], $v['doc'], $v['tiers'], $v['side'], (float) $v['rate'], $v['base'] / 100, $v['vat'] / 100,
                !empty($v['split_warn']) ? 'Taux de la pièce utilisé (lignes incohérentes)' : ''];
        }
        return $o;
    }
}
