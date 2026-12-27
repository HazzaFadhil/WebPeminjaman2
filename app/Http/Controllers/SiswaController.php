<?php

namespace App\Http\Controllers;

use App\Exports\SiswaExport;
use App\Imports\SiswaImport;
use App\Models\Siswa;
use Illuminate\Http\Request;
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
    public function importExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,xls,xlsx',
        ]);

        $file = $request->file('file');
        $namaFile = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('file_siswa'), $namaFile);

        Excel::import(new SiswaImport(), public_path('file_siswa/' . $namaFile));

        return redirect('/siswa')->with('sukses', 'Data Siswa Berhasil Diimport!');
    }
}
