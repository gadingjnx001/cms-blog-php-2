<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\KategoriArtikel;

class VisitorController extends Controller
{
    public function index()
    {
        $artikel = Artikel::with('kategori', 'penulis')
                    ->latest()
                    ->take(5)
                    ->get();

        $kategori = KategoriArtikel::all();

        return view('visitor.home', compact(
            'artikel',
            'kategori'
        ));
    }

    public function kategori($id)
    {
        $artikel = Artikel::with('kategori', 'penulis')
                    ->where('kategori_id', $id)
                    ->latest()
                    ->get();

        $kategori = KategoriArtikel::all();

        return view('visitor.home', compact(
            'artikel',
            'kategori'
        ));
    }

    public function detail($id)
    {
        $artikel = Artikel::with('kategori', 'penulis')
                    ->findOrFail($id);

        $kategori = KategoriArtikel::all();

        $terkait = Artikel::where(
                        'kategori_id',
                        $artikel->kategori_id
                    )
                    ->where('id', '!=', $artikel->id)
                    ->take(5)
                    ->get();

        return view('visitor.detail', compact(
            'artikel',
            'kategori',
            'terkait'
        ));
    }
}