<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HaloController extends Controller
{
    public function halo(string $nama)
    {
        return "Halo, " . $nama;
    }
    public function panggil()
    {
        return action([self::class, 'halo'], ['nama' => 'Diki']);
    }
}
