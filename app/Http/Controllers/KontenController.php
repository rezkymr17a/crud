<?php

namespace App\Http\Controllers;

use App\Models\Konten;
use Illuminate\Http\Request;

class KontenController extends Controller
{
    public function index()
    {
        $konten = Konten::where('user_id', auth()->id())->get();
    
        return view('konten.index', compact('konten'));
    }
    

    public function create()
    {
        return view('konten.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'platform' => 'required',
            'jenis_akun' => 'required',
            'tanggal_upload' => 'required|date',
            'status' => 'required',
            'catatan' => 'required',
        ]);

        Konten::create([
            'user_id' => auth()->id(),     // ← tambahkan ini!!
            'judul' => $request->judul,
            'platform' => $request->platform,
            'jenis_akun' => $request->jenis_akun,
            'tanggal_upload' => $request->tanggal_upload,
            'status' => $request->status,
            'catatan' => $request->catatan,
        ]);

        return redirect()->route('konten.index')->with('success', 'Konten berhasil ditambahkan');
    }

    public function edit($id)
    {
        $konten = Konten::where('id', $id)
                        ->where('user_id', auth()->id())
                        ->firstOrFail();
    
        return view('konten.edit', compact('konten'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required',
            'platform' => 'required',
            'jenis_akun' => 'required',
            'tanggal_upload' => 'required|date',
            'status' => 'required',
            'catatan' => 'required',
        ]);

        $konten = Konten::findOrFail($id);

        $konten->update([
            'judul' => $request->judul,
            'platform' => $request->platform,
            'jenis_akun' => $request->jenis_akun,
            'tanggal_upload' => $request->tanggal_upload,
            'status' => $request->status,
            'catatan' => $request->catatan,
        ]);

        return redirect()->route('konten.index')->with('success', 'Konten berhasil diperbarui');
    }

    public function destroy($id)
    {
        $konten = Konten::where('id', $id)
                        ->where('user_id', auth()->id())
                        ->firstOrFail();
    
        $konten->delete();
    
        return redirect()->route('konten.index')->with('success', 'Data berhasil dihapus');
    }
}
