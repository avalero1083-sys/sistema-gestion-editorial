<?php

namespace Database\Seeders;

use App\Models\Autor;
use App\Models\Editorial;
use App\Models\Libro;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Crear 10 Autores con sus Seudónimos (Relación 1:1)
        $autores = Autor::factory(10)->create();
        
        foreach ($autores as $autor) {
            $autor->seudonimo()->create([
                'nombre_pluma' => fake()->unique()->userName(),
                'fecha_registro' => fake()->date(),
            ]);
        }

        // 2. Crear 3 Editoriales
        $editoriales = Editorial::factory(3)->create();

        // 3. Crear 20 Libros (Relación 1:N con Editorial)
        $libros = Libro::factory(20)->create([
            'editorial_id' => $editoriales->random()->id,
        ]);

        // 4. Relación Muchos a Muchos: Asignar autores a libros
        foreach ($autores as $autor) {
            // Cada autor escribe entre 1 y 5 libros
            $autor->libros()->attach(
                $libros->random(rand(1, 5))->pluck('id')->toArray()
            );
        }

        // 5. Crear un libro con coautoría (varios autores)
        $libroCoautoria = $libros->random();
        $autoresCoautoria = $autores->random(3)->pluck('id');
        $libroCoautoria->autores()->syncWithoutDetaching($autoresCoautoria);
    }
}