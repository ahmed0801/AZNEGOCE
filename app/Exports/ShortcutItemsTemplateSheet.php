<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;

class ShortcutItemsTemplateSheet implements FromArray, WithHeadings, WithTitle, ShouldAutoSize, WithEvents
{
    public function array(): array
    {
        return [];   // feuille vide : le client de l'ERP y colle sa liste
    }

    public function headings(): array
    {
        return ["Référence ou réf. d'appel"];
    }

    public function title(): string
    {
        return 'Articles';
    }

    public function registerEvents(): array
    {
        return [AfterSheet::class => function (AfterSheet $event) {
            $sheet = $event->sheet->getDelegate();
            // colonne A au format TEXTE : Excel ne supprime plus les zéros de tête (0986494521) et ne passe plus en notation scientifique
            $sheet->getStyle('A2:A3000')->getNumberFormat()->setFormatCode('@');
            $sheet->getStyle('A1')->getFont()->setBold(true);
            $sheet->getColumnDimension('A')->setWidth(40);
        }];
    }
}
