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
        Schema::create('reviews', function (Blueprint $table) {
            // id autoincrementable de la valoracion
            $table->id();
            
            // clave foranea que vincula la valoracion con un usuario, si se borra el usuario se borra la review
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // clave foranea que vincula la valoracion con un producto, si se borra el producto se borra la review
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            
            // puntuacion numerica (ejemplo de 1 a 5 estrellas)
            $table->unsignedTinyInteger('rating');
            
            // comentario opcional del usuario sobre el producto
            $table->text('comment')->nullable();
            
            // marcas de tiempo para saber cuando se creo la valoracion
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
