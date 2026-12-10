<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Autor extends Model
{
    use HasFactory;

    protected $table = 'autor';

    protected $fillable = [
        'nombre',
        'apellidos',
        'nacionalidad',
        'fecha_nacimiento',
    ];

    protected $casts = [
        'fecha_nacimiento' => 'date',
    ];

    /**
     * Un autor tiene muchos libros.
     */
    public function libros(): HasMany
    {
        return $this->hasMany(Libro::class, 'autor_id');
    }

    /**
     * Nombre completo, para los desplegables y listados.
     */
    public function getNombreCompletoAttribute(): string
    {
        return trim($this->apellidos . ', ' . $this->nombre);
    }
}
