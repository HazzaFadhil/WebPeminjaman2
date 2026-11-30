<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DosenController extends Controller
{
    public function index(){
        $nama = "Fadhil Hazza";
        $matkul = ["GWEP 1", "WEB 1", "MOBILE 1"];
        return view('biodata', ['nama' => $nama , 'matkul' => $matkul]);
    } 
}
