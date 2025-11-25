<?php

namespace App\Http\Controllers;

use App\Models\konten;
use Illuminate\Http\Request;

class KontenController extends Controller
{
    public function index()
{
    $konten = \App\Models\konten::all();
    return view('konten.index', compact('konten'));

    
}

public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'judul'          => 'required|string|max:255',
            'jenis_akun'     => 'required',
            'platform'       => 'required',
            'tanggal_upload' => 'required|date',
            'status'         => 'required',
            'caption'        => 'required',
            'catatan'        => 'nullable|string'
        ]);

        // 2. Simpan ke Database
        konten::create($request->all());

        // 3. Redirect kembali ke halaman index dengan pesan sukses
        return redirect()->route('konten.index')
                         ->with('success', 'Konten berhasil ditambahkan!');
    }
}