<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guru;

class GuruController extends Controller
{
    //menampilkan data guru
    public function index()
    {
        $guru = Guru::All();
        return view('guru', ['guru' => $guru]);
    }

    public function hapus()
    {
        $guru = Guru::All();
        $guru->delete();
        
        return redirect('/guru');
    }
}
