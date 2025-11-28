<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Review;

class Product extends Model
{
    use HasFactory;

    // definimos los campos que pueden ser llenados masivamente
    protected $fillable = [
        'name',
        'description',
        'price',
        'stock',
    ];

    // relacion: un producto tiene muchas valoraciones
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
