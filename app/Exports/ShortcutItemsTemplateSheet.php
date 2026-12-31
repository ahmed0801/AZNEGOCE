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
        return ['Référence', "Réf. d'appel", 'Marque', 'Désignation (facultatif, pour mémoire)'];
    }

    public function title(): string
    {
        return 'Articles';
    }

    public function registerEvents(): array
    {
        return [AfterSheet::class => function (AfterSheet $event) {
            $sheet = $event->sheet->getDelegate();
            // colonnes A à C au format TEXTE : Excel ne supprime plus les zéros de tête (0986494521) et ne passe plus en notation scientifique
            $sheet->getStyle('A2:C3000')->getNumberFormat()->setFormatCode('@');
            $sheet->getStyle('A1:D1')->getFont()->setBold(true);
        }];
    }
}
