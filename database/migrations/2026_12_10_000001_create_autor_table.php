<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('autor', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->string('apellidos', 150);
            $table->string('nacionalidad', 60)->nullable();
            $table->date('fecha_nacimiento')->nullable();
            $table->timestamps();

            // El par nombre + apellidos no se puede repetir.
            $table->unique(['nombre', 'apellidos'], 'autor_nombre_apellidos_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('autor');
    }
};
