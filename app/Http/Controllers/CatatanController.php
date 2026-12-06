<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Catatan;

class CatatanController extends Controller
{
    public function tambahCatatan()
    {
        return view('tambah-catatan', [
            'catatan' => Catatan::all()
        ]);
    }

    public function proses()
    {
        return redirect('/tambah-catatan');
    }

    public function storeCatatan(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'isi'   => 'required|string',
        ]);

        Catatan::create($validated);

        return redirect('/tambah-catatan')->with('success', 'Catatan berhasil disimpan!');
    }
}