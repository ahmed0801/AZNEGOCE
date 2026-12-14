<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ItemsImport;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ArticleImportController extends Controller
{
    public function showForm()
    {
        return view('articles.import');
    }

    public function downloadTemplate()
    {
        $fileName = 'articles_template.xlsx';
        $filePath = storage_path('app/' . $fileName);

        if (file_exists($filePath)) unlink($filePath);

        $columns = [
            'code', 'name', 'description', 'category', 'subcategory', 'brand', 'unit', 'barcode',
            'cost_price', 'sale_price', 'tva_group', 'stock_min', 'stock_max', 'store',
            'location', 'is_active',
            'supplier',   'remise_achat',
            'supplier_2', 'cost_price_2', 'remise_achat_2',
            'supplier_3', 'cost_price_3', 'remise_achat_3',
            'Poids', 'Hauteur', 'Longueur', 'Largeur',
            'Ref_TecDoc', 'Code_pays', 'Code_douane', 'discount_group', 'prix_net', 'ref_appel'
        ];

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->fromArray($columns, NULL, 'A1');

        // Une valeur par colonne, dans l'ordre exact de $columns
        $example = [
            '57044',                    // code
            'SUPPORT MOTEUR LA PIECE',  // name
            '',                         // description
            'LIAISON AU SOL',           // category (code NU17 ou nom)
            '1702',                     // subcategory (code GOLDA ou libellé, ex: Amortisseurs)
            'MULTIMARQUES',             // brand
            'PIECE',                    // unit
            '8435108604300',            // barcode
            '141.35',                   // cost_price
            '183.76',                   // sale_price
            'ASSUJ (20.00%)',           // tva_group
            '2', '0',                   // stock_min, stock_max
            'MAGASIN CENTRALE',         // store
            'A-12-3',                   // location
            '1',                        // is_active
            'Exa - EXADIS', '5.00',     // supplier, remise_achat
            '', '', '',                 // supplier_2, cost_price_2, remise_achat_2
            '', '', '',                 // supplier_3, cost_price_3, remise_achat_3
            '', '', '', '',             // Poids, Hauteur, Longueur, Largeur
            '', '', '',                 // Ref_TecDoc, Code_pays, Code_douane
            'R0',                       // discount_group
            'Non',                      // prix_net (Oui / Non) : Oui = prix protégé des imports
            '',                         // ref_appel (référence d'appel, une seule)
        ];
        if (count($example) !== count($columns)) {
            throw new \RuntimeException('Modèle Excel : la ligne exemple ne correspond pas aux colonnes.');
        }

        $nbCols  = count($columns);
        $lastCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($nbCols);

        $sheet->fromArray($example, NULL, 'A2');
        $sheet->getStyle('A1:' . $lastCol . '1')->getFont()->setBold(true);

        // Colorier les groupes fournisseurs pour lisibilité
        $groupColors = [
            // fourn. 1 : colonnes supplier(Q=17) + remise_achat(R=18) → bleu clair
            ['Q', 'R', 'dce6f1'],
            // fourn. 2 : S, T, U → vert clair
            ['S', 'T', 'U', 'e2efda'],
            // fourn. 3 : V, W, X → orange clair
            ['V', 'W', 'X', 'fce4d6'],
        ];
        foreach ($groupColors as $grp) {
            $color = array_pop($grp);
            foreach ($grp as $letter) {
                $sheet->getStyle($letter . '1:' . $letter . '2')
                    ->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()->setRGB($color);
            }
        }

        for ($c = 1; $c <= $nbCols; $c++) {
            $sheet->getColumnDimensionByColumn($c)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $writer->save($filePath);

        return response()->download($filePath)->deleteFileAfterSend(false);
    }
    

    /**
     * Import with selected columns only
     */
    public function import(Request $request)
    {
        $request->validate([
            'file'            => 'required|file|mimes:xlsx,xls,csv|max:51200',
            'selected_columns' => 'nullable|array',
            'update_mode'     => 'nullable|in:skip,update',
            'skip_net_price'  => 'nullable|in:0,1',
        ]);

        // Gros fichiers (> 10 000 lignes) : pas de limite de temps, mémoire élargie, lecture par paquets (voir ItemsImport)
        @set_time_limit(0);
        @ini_set('memory_limit', '1024M');
        \Illuminate\Support\Facades\DB::disableQueryLog();

        $selectedColumns = $request->input('selected_columns', []);
        $updateMode      = $request->input('update_mode', 'update');
        $skipNetPrice    = $request->input('skip_net_price', '1') === '1';   // par défaut : on protège les prix nets

        try {
            $importer = new ItemsImport($selectedColumns, $updateMode, $skipNetPrice);
            Excel::import($importer, $request->file('file'));

            $stats = $importer->getStats();

            $msg = "Importation réussie ! {$stats['created']} créé(s), {$stats['updated']} mis à jour, {$stats['skipped']} ignoré(s).";
            if (!empty($stats['net_protected'])) {
                $msg .= " {$stats['net_protected']} article(s) à prix net protégé(s) : prix non modifiés.";
            }
            if (!empty($stats['errors'])) {
                $msg .= ' ' . count($stats['errors']) . ' erreur(s).';
            }
            if (!empty($stats['warnings'])) {
                $msg .= ' ' . count($stats['warnings']) . ' avertissement(s).';
            }

            // on ne garde en session que les 200 premiers messages (évite de saturer la session sur un gros fichier)
            $total = ['errors' => count($stats['errors']), 'warnings' => count($stats['warnings'])];
            $stats['errors']   = array_slice($stats['errors'], 0, 200);
            $stats['warnings'] = array_slice($stats['warnings'], 0, 200);
            if ($total['errors'] > 200)   $stats['errors'][]   = '… et ' . ($total['errors'] - 200) . ' autre(s) erreur(s) non listée(s).';
            if ($total['warnings'] > 200) $stats['warnings'][] = '… et ' . ($total['warnings'] - 200) . ' autre(s) avertissement(s) non listé(s).';

            return redirect()->back()->with('success', $msg)->with('import_stats', $stats);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erreur lors de l\'import : ' . $e->getMessage());
        }
    }

    /**
     * Preview the file and return columns + rows
     */
    public function preview(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:51200',
        ]);

        @set_time_limit(0);
        @ini_set('memory_limit', '1024M');

        $file = $request->file('file');
        $path = $file->getPathname();

        // Lecture légère : seulement l'en-tête + 10 lignes (on ne charge plus tout le fichier en mémoire)
        $reader = IOFactory::createReaderForFile($path);
        $totalRows = 0;
        if (method_exists($reader, 'listWorksheetInfo')) {
            try {
                $info = $reader->listWorksheetInfo($path);
                $totalRows = max(0, (int) ($info[0]['totalRows'] ?? 0) - 1);
            } catch (\Throwable $e) { $totalRows = 0; }
        }
        $reader->setReadDataOnly(true);
        $reader->setReadFilter(new class implements \PhpOffice\PhpSpreadsheet\Reader\IReadFilter {
            public function readCell($column, $row, $worksheetName = '') { return $row <= 11; }
        });
        $spreadsheet = $reader->load($path);
        $rows        = $spreadsheet->getActiveSheet()->toArray();
        // le filtre peut laisser des lignes vides jusqu'à la fin de la feuille : on les retire
        while (!empty($rows) && count(array_filter(end($rows), function ($v) { return trim((string) $v) !== ''; })) === 0) array_pop($rows);
        $spreadsheet->disconnectWorksheets();
        unset($spreadsheet);

        if (empty($rows)) {
            return response()->json(['error' => 'Fichier vide'], 422);
        }

        $headers    = array_map('strtolower', array_map('trim', $rows[0]));
        $dataPreview = [];
        $errors      = [];

        $limit = min(count($rows), 11); // header + 10 rows max for preview

        for ($i = 1; $i < $limit; $i++) {
            if (count($rows[$i]) < count($headers)) {
                $rows[$i] = array_pad($rows[$i], count($headers), '');
            }
            $row = array_combine($headers, array_slice($rows[$i], 0, count($headers)));

            $isEmpty = true;
            foreach ($row as $v) {
                if (trim((string)$v) !== '') { $isEmpty = false; break; }
            }
            if ($isEmpty) continue;

            $existing = Item::where('code', trim($row['code'] ?? ''))->first();
            $status   = $existing ? 'update' : 'new';

            if (empty(trim($row['code'] ?? ''))) {
                $errors[] = "Ligne " . ($i + 1) . " : Code manquant";
                $status   = 'error';
            }

            $dataPreview[] = array_merge(['row_number' => $i + 1, 'status' => $status], $row);
        }

        if ($totalRows <= 0) $totalRows = max(0, count($rows) - 1);

        return response()->json([
            'preview'    => $dataPreview,
            'errors'     => $errors,
            'headers'    => $headers,
            'total_rows' => $totalRows,
        ]);
    }
}