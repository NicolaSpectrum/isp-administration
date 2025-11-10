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
        Schema::create('facturas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->constrained()->onDelete('cascade');
            $table->string('numero_factura')->unique();
            $table->string('periodo'); 
            $table->date('fecha_emision');
            $table->date('inicio_periodo');
            $table->date('fin_periodo');
            $table->decimal('total', 10, 2);
            $table->decimal('saldo_pendiente', 10, 2);
            $table->decimal('saldo_anterior', 10, 2);
            $table->enum('estado', ['pendiente', 'parcial', 'pagada'])->default('pendiente');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('facturas');
    }
};
