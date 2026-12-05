<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Catatan; // Wajib ditambahkan agar Model Catatan dikenali

class CatatanController extends Controller
{
    public function tambahCatatan()
    {
        return view('tambah-catatan', [
            'catatan' => Catatan::all()
        ]);
    }

    public function storeCatatan(Request $request)
    {
        // Validasi data dari form
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'isi'   => 'required|string',
        ]);

        // Simpan ke tabel 'catatan'
        Catatan::create($validated);

        // Kembali ke halaman form beserta pesan sukses
        return redirect()->back()->with('success', 'Catatan berhasil disimpan!');
    }
}
