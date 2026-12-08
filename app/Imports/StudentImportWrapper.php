<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\SkipsUnknownSheets;

class StudentImportWrapper implements WithMultipleSheets, SkipsUnknownSheets
{
    public StudentImport $sheetImporter;

    public function __construct()
    {
        $this->sheetImporter = new StudentImport();
    }

    public function sheets(): array
    {
        // Hanya baca sheet pertama (index 0) yang berisi data siswa
        return [
            0 => $this->sheetImporter,
        ];
    }

    public function onUnknownSheet($sheetName)
    {
        // Abaikan sheet lain (seperti "Keterangan")
    }
}
