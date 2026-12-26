<?php

namespace App\Http\Controllers;

use App\Exports\SiswaExport;
use App\Models\Siswa;
use Maatwebsite\Excel\Facades\Excel;

class SiswaController extends Controller
{
    public function index()
    {
        $siswa = Siswa::all();

        return view('siswa', compact('siswa'));
    }

    public function exportExcel()
    {
        return Excel::download(new SiswaExport(), 'siswa.xlsx');
    }
}
