<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * muestra una lista de todos los productos con su promedio de valoracion
     */
    public function index()
    {
        // usamos 'withAvg' que es una herramienta poderosa de Laravel
        // calcula automaticamente el promedio de la columna 'rating' de la relacion 'reviews'
        // esto agregara un campo llamado 'reviews_avg_rating' al resultado JSON
        return Product::withAvg('reviews', 'rating')->get();
    }

    /**
     * almacena un recurso recien creado en el almacenamiento
     */
    public function store(Request $request)
    {
        // validamos los datos entrantes
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        // creamos el producto usando los datos validados
        $product = Product::create($request->all());

        // retornamos el producto creado y un codigo 201 (Created)
        return response()->json([
            'message' => 'Producto creado exitosamente',
            'data' => $product
        ], 201);
    }

    /**
     * muestra un producto especifico.
     */
    public function show(string $id)
    {
        // buscamos el producto por id, si no existe devuelve error 404 automaticamente
        return Product::findOrFail($id);
    }

    /**
     * actualiza un producto especifico en la base de datos.
     */
    public function update(Request $request, string $id)
    {
        // primero validamos los datos que se quieren actualizar
        $request->validate([
            'name' => 'string|max:255',
            'description' => 'nullable|string',
            'price' => 'numeric|min:0',
            'stock' => 'integer|min:0',
        ]);

        // buscamos el producto
        $product = Product::findOrFail($id);

        // actualizamos con los datos nuevos
        $product->update($request->all());

        // retornamos el producto actualizado
        return response()->json([
            'message' => 'Producto actualizado correctamente',
            'data' => $product
        ]);
    }

    /**
     * elimina un producto especifico de la base de datos.
     */
    public function destroy(string $id)
    {
        // buscamos el producto
        $product = Product::findOrFail($id);

        // lo eliminamos
        $product->delete();

        // retornamos respuesta de exito (204 No Content es estandar, pero usaremos mensaje JSON para que lo veas claro)
        return response()->json([
            'message' => 'Producto eliminado correctamente'
        ]);
    }

    /**
     * muestra el producto con la mejor valoracion promedio
     */
    public function topProduct()
    {
        // 1 calculamos el promedio
        // 2 ordenamos de mayor a menor (Descendente) segun ese promedio
        // 3 tomamos solo el primero (first)
        $product = Product::withAvg('reviews', 'rating')
                    ->orderByDesc('reviews_avg_rating')
                    ->first();

        if (!$product) {
            return response()->json(['message' => 'No hay productos valorados aun'], 404);
        }

        return response()->json([
            'message' => 'Producto mejor valorado encontrado',
            'data' => $product
        ]);
    }

}
