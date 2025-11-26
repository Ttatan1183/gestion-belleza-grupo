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
    Schema::create('appointments', function (Blueprint $table) {
        $table->id();
        
        // Relación con Cliente
        $table->foreignId('client_id')->constrained('clients')->onDelete('cascade');
        
        // Relación con Empleado/Admin (RF A4: guardar id de quien realiza/registra)
        $table->foreignId('user_id')->constrained('users'); 

        $table->dateTime('scheduled_at'); // Fecha y Hora de la cita (RF A2, A6)
        $table->dateTime('end_time'); // Hora calculada de finalización (RF A8)
        
        // Estados: pendiente, confirmada, finalizada, cancelada
        $table->enum('status', ['pending', 'confirmed', 'completed', 'cancelled'])->default('pending');
        
        $table->decimal('total_price', 10, 2)->default(0); // Precio total calculado
        $table->text('notes')->nullable(); // Notas adicionales
        $table->timestamps();
    });
}
};
