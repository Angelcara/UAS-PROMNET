<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class kategori extends Model
{

    use HasFactory;
    protected $table = 'kategoris';
    protected $fillable = [
        'kategori',
    ];

    public function products()
    {
        // Kategori punya banyak Products
        return $this->hasMany(Product::class, 'kategori_id', 'id');
    }
}
