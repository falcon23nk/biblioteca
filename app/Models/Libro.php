<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Libro extends Model
{
    use HasFactory;

    protected $table = 'libro';

    protected $fillable = [
        'autor_id',
        'titulo',
        'isbn',
        'anio_publicacion',
        'paginas',
        'sinopsis',
    ];

    protected $casts = [
        'anio_publicacion' => 'integer',
        'paginas'          => 'integer',
    ];

    /**
     * Un libro pertenece a un autor.
     */
    public function autor(): BelongsTo
    {
        return $this->belongsTo(Autor::class, 'autor_id');
    }
}
