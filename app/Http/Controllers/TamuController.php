<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TamuController extends Controller
{
    public function form()
    {
        return view('form');
    }

    public function proses(Request $request)
    {
        $dataBaru = [
            'nama' => $request->input('nama'),
            'pesan' => $request->input('pesan'),
            'alamat' => $request->input('alamat'),
        ];

        // ambil data lama dari session
        $daftarTamu = session('daftar_tamu', []);

        // tambahkan data baru
        $daftarTamu[] = $dataBaru;

        // simpan kembali ke session
        session(['daftar_tamu' => $daftarTamu]);

        // redirect ke daftar tamu
        return redirect()->route('daftar.tamu');
    }

    public function daftarTamu()
    {
        $daftarTamu = session('daftar_tamu', []);
        return view('daftar-tamu', compact('daftarTamu'));
    }
}
