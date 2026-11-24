<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index()
    {
        $bukus = Buku::all();

        return view('buku.index', compact('bukus'));
    }

    public function create()
    {
        return view('buku.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_buku' => 'required|string|max:255|unique:bukus,kode_buku',
            'judul_buku' => 'required|string|max:255',
            'kategori' => 'required|in:Fiksi,Non Fiksi,Pendidikan,Teknologi,Sejarah',
        ]);

        Buku::create($validated);

        return redirect()->route('buku.index')
            ->with('success', 'Data berhasil ditambahkan');
    }
}
