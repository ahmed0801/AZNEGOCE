<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\WithCustomCsvSettings;

/**
 * Lecture « brute » d'un fichier clients (xlsx / xls / csv) : aucune interprétation ici,
 * App\Services\CustomerImporter reconnaît lui-même les colonnes.
 * Ne sert qu'à régler le séparateur et l'encodage des fichiers CSV.
 */
class CustomersRawImport implements WithCustomCsvSettings
{
    private $delimiter;
    private $encoding;

    public function __construct($delimiter = ',', $encoding = 'UTF-8')
    {
        $this->delimiter = $delimiter;
        $this->encoding  = $encoding;
    }

    public function getCsvSettings(): array
    {
        return [
            'delimiter'      => $this->delimiter,
            'input_encoding' => $this->encoding,
        ];
    }
}
