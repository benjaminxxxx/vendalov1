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
        Schema::create('sucursales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cuenta_id')->constrained()->onDelete('cascade');
            $table->string('nombre');
            $table->string('direccion')->nullable();

            // Configuración extendida
            $table->string('telefono_primario')->nullable();
            $table->string('telefono_secundario')->nullable();
            $table->string('logo_url')->nullable(); // URL del logo específico de la sucursal
            $table->string('email_contacto')->nullable();
            $table->time('hora_apertura')->nullable();
            $table->time('hora_cierre')->nullable();
            $table->json('configuracion_extra')->nullable(); // Para futuros ajustes

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sucursales');
    }
};
