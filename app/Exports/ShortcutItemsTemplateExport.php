<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

/** Modèle Excel pour importer des articles dans un raccourci de « Marques vedettes » (feuille « Articles » + feuille « Mode d'emploi »). */
class ShortcutItemsTemplateExport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [new ShortcutItemsTemplateSheet(), new ShortcutItemsHelpSheet()];
    }
}
