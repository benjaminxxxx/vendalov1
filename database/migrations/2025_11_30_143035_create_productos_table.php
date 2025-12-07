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
        Schema::create('productos', function (Blueprint $table) {
            $table->id();

            // Relacionales
            $table->foreignId('sucursal_id')->constrained('sucursales')->onDelete('cascade');
            $table->foreignId('registrador_id')->nullable()->constrained('users')->nullOnDelete();

            // Información del producto
            $table->string('codigo_unico')->unique()->nullable();
            $table->string('descripcion'); // "Terno Azul Noche Slim"
            $table->string('marca')->nullable();
            $table->string('modelo')->nullable();

            // Clasificación
            $table->string('tipo_producto', 100)->nullable(); // "vestido", "terno", "zapatos", "accesorio"
            $table->string('categoria', 100)->nullable(); // "formal", "casual", "deportivo", "fiesta"
            $table->string('tag')->nullable(); // "smoking", "princesa", "oxford"
            $table->enum('genero', ['hombre', 'mujer', 'unisex', 'niño'])->nullable();

            // Atributos físicos generales
            $table->string('material')->nullable();
            $table->string('color')->nullable();
            $table->string('color_secundario')->nullable();
            $table->string('talla', 25)->nullable();        // S, M, L, XL, 38, 40, 42, etc.
            $table->string('talla_numero', 25)->nullable(); // zapatos: 35, 36, 37, 42, etc.
            $table->decimal('altura_taco', 5, 2)->nullable(); // zapatos/tacones en cm

            // Medidas específicas (útiles para vestidos/ternos)
            $table->integer('busto_cm')->nullable();
            $table->integer('cintura_cm')->nullable();
            $table->integer('cadera_cm')->nullable();
            $table->integer('hombros_cm')->nullable();
            $table->integer('largo_total_cm')->nullable();

            // Datos financieros
            $table->decimal('precio_compra', 10, 2)->nullable();
            $table->decimal('precio_venta', 10, 2)->nullable();
            $table->decimal('precio_alquiler_sugerido', 10, 2)->nullable();
            $table->date('fecha_compra')->nullable();

            // Vida útil del producto
            $table->integer('contador_alquileres')->default(0);
            $table->date('ultimo_alquiler')->nullable();
            $table->decimal('costo_mantenimiento_acumulado', 10, 2)->default(0);

            // Configuración de negocio
            $table->boolean('permitir_alquiler')->default(true);
            $table->boolean('permitir_venta')->default(true);
            $table->boolean('es_estreno')->default(true);

            $table->string('condicion_fisica', 100)->nullable(); // "nuevo", "como nuevo", "bueno", "regular", "dañado"

            $table->enum('estado', [
                'disponible',
                'alquilado',
                'vendido',
                'en_limpieza',
                'mantenimiento',
                'separado',
                'baja'
            ])->default('disponible');

            $table->string('motivo_baja')->nullable();
            $table->string('ubicacion_tienda')->nullable();
            $table->string('foto_principal')->nullable();
            $table->text('notas_internas')->nullable();
            $table->foreignId('eliminado_por')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
