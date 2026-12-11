@extends('layouts.app')

@section('title', 'Panel de administración')

@section('content')
    <h1 class="h3 mb-4">Panel de administración</h1>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card text-center">
                <div class="card-body">
                    <p class="display-5 mb-1">{{ $totalAutores }}</p>
                    <p class="text-muted mb-3">
                        {{ $totalAutores === 1 ? 'autor' : 'autores' }}
                    </p>
                    <a href="{{ route('autor.index') }}" class="btn btn-outline-primary btn-sm">
                        Ver autores
                    </a>
                    <a href="{{ route('autor.create') }}" class="btn btn-primary btn-sm">
                        Nuevo autor
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card text-center">
                <div class="card-body">
                    <p class="display-5 mb-1">{{ $totalLibros }}</p>
                    <p class="text-muted mb-3">
                        {{ $totalLibros === 1 ? 'libro' : 'libros' }}
                    </p>
                    <a href="{{ route('libro.index') }}" class="btn btn-outline-primary btn-sm">
                        Ver libros
                    </a>
                    <a href="{{ route('libro.create') }}" class="btn btn-primary btn-sm">
                        Nuevo libro
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
