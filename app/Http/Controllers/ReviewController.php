<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // <--- Para obtener el usuario del token

class ReviewController extends Controller
{
    /**
     * guarda una nueva valoracion para un producto especifico
     * recibiremos el ID del producto por la URL
     */
    public function store(Request $request, string $product_id)
    {
        // 1 validamos que el producto exista, si no existe, error 404
        $product = Product::findOrFail($product_id);

        // 2 validamos los datos de la reseña
        $request->validate([
            'rating' => 'required|integer|min:1|max:5', // Valoracion de 1 a 5 estrellas
            'comment' => 'nullable|string|max:500',     // Comentario opcional
        ]);

        // 3 creamos la reseña vinculandola al usuario y al producto
        $review = Review::create([
            'user_id' => Auth::id(),        // el ID lo sacamos del token (seguridad)
            'product_id' => $product->id,   // el ID del producto viene de la URL
            'rating' => $request['rating'],
            'comment' => $request['comment'],
        ]);

        return response()->json([
            'message' => 'Valoracion agregada exitosamente',
            'data' => $review
        ], 201);
    }
    
    // dejaremos index, show, update y destroy pendientes por ahora
}