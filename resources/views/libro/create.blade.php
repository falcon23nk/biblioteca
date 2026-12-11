@extends('layouts.app')

@section('title', 'Nuevo libro')

@section('content')
    <h1 class="h3 mb-4">Nuevo libro</h1>

    @if ($autores->isEmpty())
        <div class="alert alert-warning">
            No hay autores dados de alta, y un libro necesita un autor.
            <a href="{{ route('autor.create') }}" class="alert-link">
                Da de alta primero un autor
            </a>.
        </div>
    @else
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('libro.store') }}" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label for="autor_id" class="form-label">Autor</label>
                        <select id="autor_id"
                                name="autor_id"
                                class="form-select @error('autor_id') is-invalid @enderror">
                            <option value="">— Elige un autor —</option>
                            @foreach ($autores as $autor)
                                <option value="{{ $autor->id }}"
                                    @selected(old('autor_id') == $autor->id)>
                                    {{ $autor->apellidos }}, {{ $autor->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('autor_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="titulo" class="form-label">Título</label>
                        <input type="text"
                               id="titulo"
                               name="titulo"
                               maxlength="200"
                               value="{{ old('titulo') }}"
                               class="form-control @error('titulo') is-invalid @enderror">
                        @error('titulo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="isbn" class="form-label">ISBN</label>
                        <input type="text"
                               id="isbn"
                               name="isbn"
                               maxlength="13"
                               value="{{ old('isbn') }}"
                               class="form-control @error('isbn') is-invalid @enderror">
                        <div class="form-text">10 o 13 dígitos, sin guiones.</div>
                        @error('isbn')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="anio_publicacion" class="form-label">
                                Año de publicación
                            </label>
                            <input type="number"
                                   id="anio_publicacion"
                                   name="anio_publicacion"
                                   min="1000"
                                   max="{{ date('Y') }}"
                                   value="{{ old('anio_publicacion') }}"
                                   class="form-control @error('anio_publicacion') is-invalid @enderror">
                            @error('anio_publicacion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="paginas" class="form-label">
                                Páginas <span class="text-muted">(opcional)</span>
                            </label>
                            <input type="number"
                                   id="paginas"
                                   name="paginas"
                                   min="1"
                                   value="{{ old('paginas') }}"
                                   class="form-control @error('paginas') is-invalid @enderror">
                            @error('paginas')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="sinopsis" class="form-label">
                            Sinopsis <span class="text-muted">(opcional)</span>
                        </label>
                        <textarea id="sinopsis"
                                  name="sinopsis"
                                  rows="4"
                                  maxlength="2000"
                                  class="form-control @error('sinopsis') is-invalid @enderror">{{ old('sinopsis') }}</textarea>
                        <div class="form-text">Máximo 2000 caracteres.</div>
                        @error('sinopsis')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Guardar libro</button>
                    <a href="{{ route('libro.index') }}" class="btn btn-link">Cancelar</a>
                </form>
            </div>
        </div>
    @endif
@endsection
