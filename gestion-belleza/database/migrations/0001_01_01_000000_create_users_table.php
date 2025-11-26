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
    Schema::create('users', function (Blueprint $table) {
        $table->id(); // ID
        $table->string('name'); // Nombre completo
        $table->string('email')->unique(); // Correo (Login)
        $table->string('phone')->nullable(); // Teléfono
        $table->string('password'); // Contraseña (RF B2)
        // El documento dice un ÚNICO rol, así que no necesitamos tabla de roles compleja, 
        // dejaremos un campo 'role' por si acaso crece.
        $table->string('role')->default('admin'); 
        $table->rememberToken();
        $table->timestamps();
    });
}
};
