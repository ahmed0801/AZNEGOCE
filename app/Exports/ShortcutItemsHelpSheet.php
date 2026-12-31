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
            ["1. Remplissez la feuille « Articles » : une ligne par article, dans la colonne « Référence ou réf. d'appel »."],
            ["2. Option : ajoutez une colonne « Marque » à droite si une même référence existe chez plusieurs marques ; elle sert à choisir le bon article."],
            ["3. Une seule colonne suffit : écrivez la référence OU la référence d'appel, le système cherche tout seul (référence de l'article, puis référence d'appel, puis autres références TecDoc / code-barres)."],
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
