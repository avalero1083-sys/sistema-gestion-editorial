<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Editorial extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'pais'];

    // Relación Uno a Muchos: La editorial publica muchos libros
    public function libros(): HasMany
    {
        return $this->hasMany(Libro::class);
    }
}