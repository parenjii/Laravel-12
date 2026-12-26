<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Product;

class Kategori extends Model
{
    protected $guarded = ['id', 'created_at', 'updated_at'];
    public $table = 'kategoris';

    public function products(){
        return $this->hasMany (Product::class, 'id_kategori', 'id');
    }
}
