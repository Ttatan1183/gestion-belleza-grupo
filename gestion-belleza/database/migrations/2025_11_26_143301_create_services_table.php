<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('services', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // Nombre
        $table->text('description')->nullable(); // Descripción
        $table->decimal('price', 10, 2); // Precio (RF C3)
        $table->integer('duration_minutes'); // Duración en minutos (RF A8 - vital para sumar tiempo)
        $table->string('category')->nullable(); // Categoría (RF C2)
        $table->boolean('is_active')->default(true); // Para borrado lógico
        $table->timestamps();
    });
}
};
