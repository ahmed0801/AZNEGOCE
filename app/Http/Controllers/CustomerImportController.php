<?php

namespace App\Http\Controllers;

use App\Services\CustomerImporter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

/**
 * Import Excel des clients (page /customers, bouton « Importer »).
 * Aucune route existante n'est modifiée : 3 routes nouvelles (voir ROUTES_A_AJOUTER.txt).
 */
class CustomerImportController extends Controller
{
    private function rules()
    {
        return [
            'file'              => 'required|file|mimes:xlsx,xls,csv|max:10240',
            'tva_group_id'      => 'required|exists:tva_groups,id',
            'discount_group_id' => 'required|exists:discount_groups,id,type,client',
            'payment_mode_id'   => 'required|exists:payment_modes,id',
            'payment_term_id'   => 'required|exists:payment_terms,id',
        ];
    }

    private function messages()
    {
        return [
            'file.required'              => 'Choisissez un fichier Excel ou CSV.',
            'file.mimes'                 => 'Format accepté : .xlsx, .xls ou .csv.',
            'file.max'                   => 'Fichier trop lourd (10 Mo maximum).',
            'tva_group_id.required'      => 'Choisissez un groupe TVA par défaut.',
            'discount_group_id.required' => 'Choisissez un groupe remise par défaut.',
            'payment_mode_id.required'   => 'Choisissez un mode de paiement par défaut.',
            'payment_term_id.required'   => 'Choisissez une condition de paiement par défaut.',
        ];
    }

    /** Même traitement pour l'analyse (écrit = false) et l'import réel (écrit = true). */
    private function handle(Request $request, $commit)
    {
        $request->validate($this->rules(), $this->messages());

        @set_time_limit(0);
        @ini_set('memory_limit', '512M');

        $defaults = $request->only(['tva_group_id', 'discount_group_id', 'payment_mode_id', 'payment_term_id']);
        try {
            $importer = new CustomerImporter();
            $rows = CustomerImporter::readRows($request->file('file'));
            if (!$rows) return response()->json(['message' => 'Le fichier est vide.'], 422);
            $plan = $importer->process($rows, $defaults, $commit);
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        } catch (\Throwable $e) {
            Log::error('[customers.import] ' . ($commit ? 'import' : 'analyse') . ' : ' . $e->getMessage());
            return response()->json(['message' => ($commit ? 'Import impossible, rien n\'a été enregistré. ' : 'Lecture impossible. ') . 'Détail : ' . $e->getMessage()], 500);
        }

        $dbSkipped   = count(array_filter($plan['skipped'], function ($s) { return $s['reason'] === 'db'; }));
        $fileSkipped = count($plan['skipped']) - $dbSkipped;

        if ($commit) {
            $u = $request->user();
            Log::info('[customers.import] ' . ($u ? $u->name : '?') . ' : ' . $plan['created'] . ' client(s) créé(s) (' . $plan['first_code'] . ' → ' . $plan['last_code'] . '), '
                . $dbSkipped . ' déjà en base, ' . $fileSkipped . ' doublon(s) du fichier, ' . count($plan['errors']) . ' erreur(s)');
        }

        $sample = [];
        foreach (array_slice($plan['to_create'], 0, 10) as $r) {
            $sample[] = ['line' => $r['_line'], 'code' => $r['code'], 'name' => $r['name'], 'type' => $r['type'], 'city' => $r['city'], 'phone1' => $r['phone1']];
        }

        return response()->json([
            'ok'              => true,
            'committed'       => (bool) $commit,
            'total'           => $plan['total'],
            'create_count'    => count($plan['to_create']),
            'created'         => $plan['created'],
            'skip_db'         => $dbSkipped,
            'skip_file'       => $fileSkipped,
            'error_count'     => count($plan['errors']),
            'warning_count'   => count($plan['warnings']),
            'first_code'      => $plan['first_code'],
            'last_code'       => $plan['last_code'],
            'code_ignored'    => !empty($plan['code_ignored']),
            'ignored_columns' => $plan['ignored_columns'],
            'sample'          => $sample,
            'skipped'         => array_slice($plan['skipped'], 0, 200),
            'errors'          => array_slice($plan['errors'], 0, 200),
            'warnings'        => array_slice($plan['warnings'], 0, 100),
        ]);
    }

    public function preview(Request $request)
    {
        return $this->handle($request, false);
    }

    public function import(Request $request)
    {
        return $this->handle($request, true);
    }

    /** Modèle Excel : feuille « Clients » (2 exemples) + feuille « Aide » (colonnes et valeurs possibles). */
    public function template()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Clients');

        $headers = ['Nom *', 'Type', 'Email', 'Téléphone 1', 'Téléphone 2', 'Adresse', 'Adresse livraison', 'Ville', 'Pays',
                    'Matricule fiscal', 'Compte bancaire', 'Plafond', 'Risque', 'Groupe TVA', 'Groupe remise', 'Mode de paiement', 'Condition de paiement'];
        $sheet->fromArray($headers, null, 'A1');
        $sheet->fromArray([
            ['Garage Martin', 'professionnel', 'contact@garage-martin.fr', '0612345678', '', '12 rue des Lilas', '', 'Lyon', 'France', '', '', 5000, '', '', '', '', ''],
            ['Dupont Jean', 'particulier', '', '0698765432', '', '8 avenue Foch', '', 'Paris', 'France', '', '', 0, '', '', '', '', ''],
        ], null, 'A2');

        // téléphones en texte : Excel ne supprime plus le 0 du début
        $sheet->getStyle('D2:E5000')->getNumberFormat()->setFormatCode('@');
        $sheet->getStyle('A1:Q1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '1F3A6E']],
        ]);
        foreach (range('A', 'Q') as $col) $sheet->getColumnDimension($col)->setWidth(in_array($col, ['A', 'C', 'F', 'G']) ? 28 : 18);
        $sheet->freezePane('A2');

        $help = $spreadsheet->createSheet();
        $help->setTitle('Aide');
        $lines = [
            ['Import des clients'],
            [''],
            ['Seul le Nom est obligatoire.'],
            ['Le code client n\'est pas à remplir : chaque nouveau client reçoit automatiquement le numéro suivant de la souche « client ».'],
            ['Un client dont le nom existe déjà (ou qui apparaît deux fois dans le fichier) n\'est pas importé. Majuscules, accents et espaces multiples sont ignorés pour la comparaison.'],
            ['Le solde n\'est pas importé : il démarre à 0.'],
            ['Type : particulier, jobber ou professionnel (vide = particulier).'],
            ['Groupe TVA / remise, mode et condition de paiement : écrivez le nom exact de la liste ci-dessous. Vide ou inconnu = valeur par défaut choisie dans la fenêtre d\'import.'],
            [''],
        ];
        $row = 1;
        foreach ($lines as $l) { $help->setCellValue('A' . $row, $l[0]); $row++; }
        $help->getStyle('A1')->getFont()->setBold(true)->setSize(14);

        $lists = [
            'Groupes TVA'                => DB::table('tva_groups')->orderBy('id')->get()->map(function ($g) { return $g->name; })->all(),
            'Groupes remise (clients)'   => DB::table('discount_groups')->where('type', 'client')->orderBy('id')->pluck('name')->all(),
            'Modes de paiement'          => DB::table('payment_modes')->where('type', 'encaissement')->orderBy('id')->pluck('name')->all(),
            'Conditions de paiement'     => DB::table('payment_terms')->orderBy('id')->pluck('label')->all(),
        ];
        $col = 'A';
        $start = $row;
        foreach ($lists as $title => $values) {
            $help->setCellValue($col . $start, $title);
            $help->getStyle($col . $start)->getFont()->setBold(true);
            $r = $start + 1;
            foreach ($values as $v) { $help->setCellValue($col . $r, $v); $r++; }
            $col++;
        }
        foreach (['A', 'B', 'C', 'D'] as $c) $help->getColumnDimension($c)->setWidth(34);
        $spreadsheet->setActiveSheetIndex(0);

        return response()->streamDownload(function () use ($spreadsheet) {
            (new Xlsx($spreadsheet))->save('php://output');
        }, 'modele_import_clients.xlsx', ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']);
    }
}
