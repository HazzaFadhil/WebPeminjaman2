<?php

namespace App\Imports;

use App\Models\Siswa;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;

class SiswaImport implements ToModel, WithStartRow
{
   
    public function startRow(): int
    {
        return 2;
    }
    public function model(array $row)
    {
        if (empty($row[1]) && empty($row[2])) {
            return null;
        }

        return new Siswa([
            'nama'   => $row[1],
            'nis'    => $row[2],
            'alamat' => $row[3] ?? '',
        ]);
    }
}
