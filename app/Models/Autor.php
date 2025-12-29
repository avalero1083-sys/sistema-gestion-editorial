<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Autor extends Model
{
    use HasFactory;

    protected $fillable = ['nombre_real', 'email'];

    // Relación Uno a Uno: El autor tiene un seudónimo
    public function seudonimo(): HasOne
    {
        return $this->hasOne(Seudonimo::class);
    }

    // Relación Muchos a Muchos: El autor ha escrito muchos libros
    public function libros(): BelongsToMany
    {
        return $this->belongsToMany(Libro::class);
    }
}