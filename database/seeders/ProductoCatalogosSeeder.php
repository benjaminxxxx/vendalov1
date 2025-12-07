<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductoCatalogosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
          DB::table('producto_categorias')->insert([
            ['nombre' => 'formal'],
            ['nombre' => 'casual'],
            ['nombre' => 'deportivo'],
            ['nombre' => 'fiesta'],
            ['nombre' => 'gala'],
        ]);

        DB::table('producto_tipos')->insert([
            ['nombre' => 'terno'],
            ['nombre' => 'vestido'],
            ['nombre' => 'zapatos'],
            ['nombre' => 'accesorio'],
            ['nombre' => 'blusa'],
            ['nombre' => 'pantalón'],
        ]);

        DB::table('producto_colores')->insert([
            ['nombre' => 'negro'],
            ['nombre' => 'blanco'],
            ['nombre' => 'azul'],
            ['nombre' => 'rojo'],
            ['nombre' => 'verde'],
            ['nombre' => 'beige'],
            ['nombre' => 'plateado'],
            ['nombre' => 'dorado'],
        ]);

        DB::table('producto_tallas')->insert([
            ['nombre' => 'XS'],
            ['nombre' => 'S'],
            ['nombre' => 'M'],
            ['nombre' => 'L'],
            ['nombre' => 'XL'],
            ['nombre' => 'XXL'],
        ]);

        DB::table('producto_talla_numeros')->insert([
            ['nombre' => '34'],
            ['nombre' => '35'],
            ['nombre' => '36'],
            ['nombre' => '37'],
            ['nombre' => '38'],
            ['nombre' => '39'],
            ['nombre' => '40'],
            ['nombre' => '41'],
            ['nombre' => '42'],
            ['nombre' => '43'],
        ]);

        DB::table('producto_condiciones')->insert([
            ['nombre' => 'nuevo'],
            ['nombre' => 'como nuevo'],
            ['nombre' => 'bueno'],
            ['nombre' => 'regular'],
            ['nombre' => 'dañado'],
        ]);

        DB::table('producto_estados')->insert([
            ['nombre' => 'disponible'],
            ['nombre' => 'alquilado'],
            ['nombre' => 'vendido'],
            ['nombre' => 'en_limpieza'],
            ['nombre' => 'mantenimiento'],
            ['nombre' => 'separado'],
            ['nombre' => 'baja'],
        ]);
    }
}
