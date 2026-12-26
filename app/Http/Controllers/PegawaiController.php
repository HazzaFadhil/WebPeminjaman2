<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Pegawai;

use Barryvdh\DomPDF\Facade\Pdf;

class PegawaiController extends Controller
{
    public function index()
    {
        $pegawai = Pegawai::all();
        return view('pegawai', ['pegawai' => $pegawai]);
    }

    public function tambah()
    {
        return view('pegawai_tambah');
    }

    public function store(Request $request)
    {
        $request->validate([
            'pegawai_nama' => 'required|max:50',
            'pegawai_jabatan' => 'required|max:100',
            'pegawai_umur' => 'required|integer',
            'pegawai_alamat' => 'required',

        ]);

        Pegawai::create([
            'pegawai_nama' => $request->pegawai_nama,
            'pegawai_jabatan' => $request->pegawai_jabatan,
            'pegawai_umur' => $request->pegawai_umur,
            'pegawai_alamat' => $request->pegawai_alamat,
        ]);

        return redirect('/pegawai');
    }

    public function edit($id)
    {
        $pegawai = Pegawai::findOrFail($id);
        return view('pegawai_edit', ['pegawai' => $pegawai]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'pegawai_nama' => 'required|max:50',
            'pegawai_jabatan' => 'required|max:100',
            'pegawai_umur' => 'required|integer',
            'pegawai_alamat' => 'required',
        ]);

        $pegawai = Pegawai::findOrFail($id);
        $pegawai->update([
            'pegawai_nama' => $request->pegawai_nama,
            'pegawai_jabatan' => $request->pegawai_jabatan,
            'pegawai_umur' => $request->pegawai_umur,
            'pegawai_alamat' => $request->pegawai_alamat,
        ]);

        return redirect('/pegawai');
    }

    public function hapus($id)
    {
        $pegawai = Pegawai::findOrFail($id);
        $pegawai->delete();

        return redirect('/pegawai');
    }

    public function cetakPdf()
    {
        $pegawai = Pegawai::all();

        $pdf = Pdf::loadView('pegawai_pdf', compact('pegawai'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-pegawai.pdf');
        // Atau ganti ke ->stream('laporan-pegawai.pdf') jika ingin tampil langsung di tab browser.

    }
}