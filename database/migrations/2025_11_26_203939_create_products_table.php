<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            // id autoincrementable del producto
            $table->id();
            
            // nombre del producto, tipo string
            $table->string('name');
            
            // descripcion del producto, permitimos que sea nulo si no hay detalle
            $table->text('description')->nullable();
            
            // precio del producto con 8 digitos en total y 2 decimales
            $table->decimal('price', 8, 2);
            
            // cantidad de productos en inventario
            $table->integer('stock');
            
            // marcas de tiempo created_at y updated_at
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
