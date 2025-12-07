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
        Schema::create('galeria_imagenes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cuenta_id')->constrained()->onDelete('cascade');

            $table->string('titulo')->nullable();
            $table->string('ruta_archivo');             // /storage/..., https://s3...
            $table->string('tipo_archivo')->default('imagen'); // imagen, video

            // Campos recomendados
            $table->string('origen')->default('local'); // local, s3, do_spaces, gdrive, url
            $table->string('mime')->nullable();         // image/jpeg
            $table->string('tags')->nullable();  
            $table->unsignedBigInteger('tamano_bytes')->nullable();

            // Metadatos multimedia
            $table->unsignedInteger('anchura')->nullable();
            $table->unsignedInteger('altura')->nullable();
            $table->unsignedInteger('duracion_seg')->nullable(); // videos
            $table->string('descripcion')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('galeria_imagenes');
    }
};
