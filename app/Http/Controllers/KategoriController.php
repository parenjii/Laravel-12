<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;

class KategoriController extends Controller
{
    public function index(){
        $kategoris = Kategori::all();
        return view('kategori.index', compact('kategoris'));
    }

   public function store()
    {
    $kategori = new Kategori();
    $kategori->kategori = 'Alat Mendaki';
    $kategori->keterangan = 'Alat untuk mendaki gunung';
    $kategori->save();

    $kategori = new Kategori();
    $kategori->kategori = 'Keperluan Motor';
    $kategori->keterangan = 'Alat untuk membetulkan motor';
    $kategori->save();

    return redirect(url('/kategori'));
    }

    public function update($id)
    {
    $kategori = Kategori::find($id);
    $kategori->keterangan = 'Alat punya mama';
    $kategori->save();

    return redirect(url('/kategori'));
}

public function destroy($id){
    $kategori = Kategori::find($id);
    $kategori->delete();
    
    return redirect(url('/kategori'));
    }

public function show($id){
    $kategori= Kategori::find($id);
    return view('kategori.show', compact('kategori'));
    }

}
