<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('alquileres', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->constrained();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // Vendedor
            $table->foreignId('sucursal_id')->constrained('sucursales')->onDelete('restrict');

            $table->decimal('precio_total', 10, 2); // Lo que paga por el servicio
            $table->decimal('monto_garantia', 10, 2)->default(0); // Dinero en custodia

            $table->enum('estado', [
                'reservado',
                'entregado', // Cliente tiene la ropa
                'esperando_retorno', // Ya pasó la fecha y no vuelve
                'finalizado',
                'anulado'
            ])->default('reservado');

            $table->date('fecha_entrega');
            $table->date('fecha_maximo_retorno');
            $table->date('fecha_devolucion_real')->nullable();

            $table->text('observaciones')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alquileres');
    }
};
