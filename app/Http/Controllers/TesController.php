<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TesController extends Controller
{
    public function tampilkanSession(Request $request)
    {
        if ($request->session()->has('nama')) {
            return response($request->session()->get('nama'));
        }
        return response('Tidak ada data dalam session.');
    }
    public function buatSession(Request $request)
    {
        $request->session()->put('nama', 'Fadhil Hazza');
        return response('Data telah ditambahkan ke session.');
    }

    public function hapusSession(Request $request)
    {
        $request->session()->forget('nama');

        return response('Data telah dihapus dari session');
    }
}
