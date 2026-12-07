<?php
 
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
 
class PegawaiController extends Controller
{
    public function index()
    {
        //mengambil data dari table pegawai
        $pegawai = DB::table('pegawai')->get();

        //mengirim data pegawai ke view index
        return view('index', ['pegawai' => $pegawai]);

        //syntax diatas ini kaya select * from pegawai aja. nah return view ini untuk
        //nampilin ke view

    }

    public function tambah() 
    {
        return view('tambah_index');
    }

    public function formulir() {

        return view('formulir');

    }

    public function proses(Request $request){
        $nama = $request->input('nama');
     	$alamat = $request->input('alamat');
        return "Nama : ".$nama.", alamat : ".$alamat;
    }

    
 
}