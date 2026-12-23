<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;

class EnkripsiController extends Controller
{
    public function enkripsi()
    {
        $teksAsli = 'Belajar Laravel di Malasngoding';
        $encrypted = Crypt::encryptString($teksAsli);
        $decrypted = Crypt::decryptString($encrypted);

        return response(
            "Hasil Enkripsi: {$encrypted}<br><br>Hasil Dekripsi: {$decrypted}"
        );
    }

    public function data()
    {
        $parameter = [
            'nama' => 'Fadhil Hazza',
            'pekerjaan' => 'Mahasiswa Informatika',
        ];

        $enkripsi = Crypt::encrypt($parameter);
        $urlAman = urlencode($enkripsi);

        return response("<a href='/data/{$urlAman}'>Klik Data Terenkripsi</a>");
    }

    public function dataProses(string $data_rahasia)
    {
        try {
            $data = Crypt::decrypt(urldecode($data_rahasia));
        } catch (DecryptException) {
            return response('Payload tidak valid atau sudah diubah.', 400);
        }

        return response(
            "Nama: {$data['nama']}<br>Pekerjaan: {$data['pekerjaan']}"
        );
    }
}
