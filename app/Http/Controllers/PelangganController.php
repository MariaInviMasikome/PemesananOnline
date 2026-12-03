<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function form()
    {
        return view('masuk');
    }

    public function simpan(Request $request)
    {
        $data = $request->validate([
            'nama'       => 'required|string|max:50',
            'nomor_meja' => 'required|integer|min:1|max:100',
        ]);

        session(['pelanggan' => $data]);

        return redirect('/menu');
    }

    public function keluar()
    {
        session()->forget('pelanggan');
        return redirect('/');
    }
}