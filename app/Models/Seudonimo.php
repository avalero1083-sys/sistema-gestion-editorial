<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Seudonimo extends Model
{
    use HasFactory;

    protected $fillable = ['autor_id', 'nombre_pluma', 'fecha_registro'];

    // Relación Uno a Uno: El seudónimo pertenece a un autor
    public function autor(): BelongsTo
    {
        return $this->belongsTo(Autor::class);
    }
}