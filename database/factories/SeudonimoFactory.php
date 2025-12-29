<?php

namespace Database\Factories;

use App\Models\Seudonimo;
use Illuminate\Database\Eloquent\Factories\Factory;

class SeudonimoFactory extends Factory
{
    protected $model = Seudonimo::class;

    public function definition(): array
    {
        return [  // ✅ CORRECTO - corchete de apertura
            'nombre_pluma' => $this->faker->unique()->userName(),
            'fecha_registro' => $this->faker->date(),
        ];  // ✅ CORRECTO - corchete de cierre
    }
}