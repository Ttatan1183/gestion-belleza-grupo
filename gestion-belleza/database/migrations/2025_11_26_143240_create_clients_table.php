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
    Schema::create('clients', function (Blueprint $table) {
        $table->id();
        $table->string('first_name'); // Nombre
        $table->string('last_name'); // Apellido
        $table->string('cedula')->unique(); // Cédula (RF B1)
        $table->string('email')->nullable(); // Correo
        $table->string('phone'); // Teléfono (Vital para notificaciones RF A10)
        $table->string('alias')->nullable(); // Alias (RF B1)
        $table->timestamps();
    });
}
};
