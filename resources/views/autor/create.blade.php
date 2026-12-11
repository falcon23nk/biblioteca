@extends('layouts.app')

@section('title', 'Nuevo autor')

@section('content')
    <h1 class="h3 mb-4">Nuevo autor</h1>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('autor.store') }}" novalidate>
                @csrf

                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre</label>
                    <input type="text"
                           id="nombre"
                           name="nombre"
                           maxlength="100"
                           value="{{ old('nombre') }}"
                           class="form-control @error('nombre') is-invalid @enderror">
                    @error('nombre')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="apellidos" class="form-label">Apellidos</label>
                    <input type="text"
                           id="apellidos"
                           name="apellidos"
                           maxlength="150"
                           value="{{ old('apellidos') }}"
                           class="form-control @error('apellidos') is-invalid @enderror">
                    @error('apellidos')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="nacionalidad" class="form-label">
                        Nacionalidad <span class="text-muted">(opcional)</span>
                    </label>
                    <input type="text"
                           id="nacionalidad"
                           name="nacionalidad"
                           maxlength="60"
                           value="{{ old('nacionalidad') }}"
                           class="form-control @error('nacionalidad') is-invalid @enderror">
                    @error('nacionalidad')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="fecha_nacimiento" class="form-label">
                        Fecha de nacimiento <span class="text-muted">(opcional)</span>
                    </label>
                    <input type="date"
                           id="fecha_nacimiento"
                           name="fecha_nacimiento"
                           value="{{ old('fecha_nacimiento') }}"
                           class="form-control @error('fecha_nacimiento') is-invalid @enderror">
                    @error('fecha_nacimiento')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Guardar autor</button>
                <a href="{{ route('autor.index') }}" class="btn btn-link">Cancelar</a>
            </form>
        </div>
    </div>
@endsection
