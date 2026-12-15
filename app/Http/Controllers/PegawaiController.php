<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Pegawai;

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
}