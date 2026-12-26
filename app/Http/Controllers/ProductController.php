<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

class ProductController extends Controller
{
    public function index(){
        $products = DB::table('products')
        ->join('kategoris', 'products.id_kategori', '=', 'kategoris.id')
        ->join('merek', 'products.id_merek', '=', 'merek.id_merek')
        ->select('products.*','kategoris.kategori as nama_kategori','merek.nama_merek as nama_merek')
        ->get();

        $jumlah = $products->count();
        return view('product.index', compact('products', 'jumlah'));
    }
    public function store(){
        DB::table('products')->insert([
            'nama' => 'Roti Kopi',
            'id_kategori' => 1,
            'id_merek' => 1,
            'qty' => 2,
            'harga_beli' => 10000,
            'harga_jual' => 15000,
        ]);
		echo 'Data berhasil disimpan';
    }
    public function update()
    {
        DB::table('products')->where('id', 1)->update([
            'harga_beli' => 14000,
            'harga_jual' => 20000,
        ]);
		echo 'Data berhasil dirubah';
    }
    public function destroy()
    {
        DB::table('products')->where('id', 1)->delete();
		echo 'Data berhasil dirubah';
    }

}
