<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;

class ShortcutItemsHelpSheet implements FromArray, WithTitle, ShouldAutoSize
{
    public function array(): array
    {
        return [
            ["Mode d'emploi"],
            [''],
            ["1. Remplissez la feuille « Articles » : une ligne par article. Seule une des colonnes « Référence » ou « Réf. d'appel » est nécessaire."],
            ["2. « Marque » est facultative : elle sert seulement à choisir le bon article quand la même référence existe chez plusieurs marques."],
            ["3. Le rapprochement se fait sur la référence de l'article, puis la référence d'appel, puis les autres références (TecDoc, code-barres)."],
            ["   Les espaces, tirets, points et barres sont ignorés (« 0986-494-521 » = « 0986494521 »). Un zéro de tête perdu par Excel est retrouvé."],
            ["4. Les articles introuvables, inactifs ou ambigus sont listés dans le rapport affiché après l'import ; rien n'est ajouté à tort."],
            ["5. Fichiers acceptés : .xlsx, .xls, .csv (5 Mo, 3000 lignes maximum). Seule la première feuille est lue."],
            ["6. Sans en-têtes, la première colonne est lue comme la référence."],
        ];
    }

    public function title(): string
    {
        return "Mode d'emploi";
    }
}
