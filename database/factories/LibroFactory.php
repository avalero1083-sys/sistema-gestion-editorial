<?php

namespace Database\Factories;

use App\Models\Libro;
use Illuminate\Database\Eloquent\Factories\Factory;

class LibroFactory extends Factory
{
    protected $model = Libro::class;

    public function definition(): array
    {
        return [
            'titulo' => $this->faker->unique()->sentence(4),
            'isbn' => $this->faker->unique()->isbn13(),
            'paginas' => $this->faker->numberBetween(100, 800),
        ];
    }
}
