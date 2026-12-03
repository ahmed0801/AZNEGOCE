<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

/** Export simple d'un inventaire (feuille de comptage à l'aveugle ou résultats). */
class InventoryExport implements FromArray, WithHeadings, ShouldAutoSize
{
    private $rows; private $heads;

    public function __construct(array $rows, array $heads)
    {
        $this->rows = $rows; $this->heads = $heads;
    }

    public function array(): array { return $this->rows; }
    public function headings(): array { return $this->heads; }
}
