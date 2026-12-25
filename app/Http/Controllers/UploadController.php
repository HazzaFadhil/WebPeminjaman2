<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Gambar;
use Illuminate\Support\Facades\File;


class UploadController extends Controller
{
    public function upload()
    {
        $gambar = Gambar::latest()->get();

        return view('upload', ['gambar' => $gambar]);
    }
    
    public function prosesUpload(Request $request)
    {
        $request->validate([
            'file'=> 'required|file|image|mimes:jpeg,png,jpg|max:2048',
            'keterangan'=> 'required|string|max:255',
        ]);

        $file = $request->file('file');
        $namaFile = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());

        $tujuanUpload = public_path('data_file');
        $file->move($tujuanUpload, $namaFile);

        Gambar::create([
            'file' => $namaFile,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->back();
    }

    public function hapus(int $id)
    {
        $gambar = Gambar::findOrFail($id);

        $pathFile = public_path('data_file/' . $gambar->file);
        if (File::exists($pathFile)) {
            File::delete($pathFile);
        }

        $gambar->delete();
        
        return redirect()->back()->with('status', 'Data dan File berhasil dihapus.');
    }
}
