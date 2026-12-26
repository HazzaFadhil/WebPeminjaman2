<?php

namespace App\Http\Controllers;
use App\Mail\MalasngodingEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class MalasngodingController extends Controller
{
    public function input()
    {
        return view('input');
    }

    public function proses(Request $request)
    {
        $request->validate([
            'nama' => 'required|min:5|max:20',
            'pekerjaan' => 'required',
            'usia' => 'required|numeric',
        ]);

        return view('proses', ['data' => $request]);
    }
    public function index(string $nama)
    {
        if ($nama === 'malasngoding') {
            abort(403, 'Anda tidak punya akses karena anda Malas Ngoding');
        }

        if ($nama === 'diki') {
            return "Halo, {$nama}";
        }

        abort(404);
    }

    public function kirimEmail()
    {
        Mail::to('testing@example.com')->send(new MalasngodingEmail());

        return 'Email telah dikirim.';
    }
}
