<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('payments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('appointment_id')->constrained('appointments');
        $table->decimal('amount', 10, 2);
        $table->string('payment_method'); // Efectivo, Transferencia, Nequi (RF D3)
        $table->date('payment_date');
        $table->timestamps();
    });
}
};
