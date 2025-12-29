<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Libro extends Model
{
    use HasFactory;

    protected $fillable = ['editorial_id', 'titulo', 'isbn', 'paginas'];

    // Relación Uno a Muchos: El libro pertenece a una editorial
    public function editorial(): BelongsTo
    {
        return $this->belongsTo(Editorial::class);
    }

    // Relación Muchos a Muchos: El libro tiene varios autores
    public function autores(): BelongsToMany
    {
        return $this->belongsToMany(Autor::class);
    }
}