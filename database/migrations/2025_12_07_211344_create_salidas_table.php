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
        Schema::create('salidas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('sucursal_id')
                ->nullable()
                ->constrained('sucursales')
                ->onDelete('set null');
            // 🔗 Relación con producto (puede quedar null si se borra el producto)
            $table->foreignId('producto_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            // 🔗 Relación con venta (solo si la salida fue por una venta)
            $table->foreignId('venta_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            // Tipo de salida: venta, alquiler, deterioro, regalo, perdida, remate, etc.
            $table->string('tipo');

            // Estado físico final del producto si aplica
            $table->string('estado_final')->nullable();

            // 🧊 Snapshot congelado del producto al momento de la salida
            $table->text('descripcion');

            // 💰 Costos asociados
            $table->decimal('costo_compra', 10, 2)->default(0);
            $table->decimal('costo_extra', 10, 2)->default(0); // viajes, mantenimiento, etc.

            // 💸 Ingresos asociados a la salida (venta, remate o alquiler total)
            $table->decimal('ingreso', 10, 2)->default(0);

            // 📊 Margen final de ganancia (puede ser negativo)
            $table->decimal('margen', 10, 2);

            // Fecha de salida definitiva del inventario
            $table->dateTime('fecha_salida');

            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salidas');
    }
};
