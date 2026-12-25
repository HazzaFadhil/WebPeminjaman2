<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class HashController extends Controller
{
    public function hash()
    {
        $hashed = Hash::make('halo123');

        return response("Hasil Hash: {$hashed}");
    }

    public function cek()
    {
        $contohDb = Hash::make('halo123');
        $cocok = Hash::check('halo123', $contohDb);
        $salah = Hash::check('salah123', $contohDb);

        return response(
            'Cek Benar: ' . ($cocok ? 'VALID' : 'TIDAK VALID') . '<br>' .
            'Cek Salah: ' . ($salah ? 'VALID' : 'TIDAK VALID')
        );
    }
}
