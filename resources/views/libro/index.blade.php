@extends('layouts.app')

@section('title', 'Libros')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Libros</h1>
        <a href="{{ route('libro.create') }}" class="btn btn-primary">Nuevo libro</a>
    </div>

    @if ($libros->isEmpty())
        <div class="alert alert-info">
            Todavía no hay libros dados de alta.
        </div>
    @else
        <div class="table-responsive bg-white rounded shadow-sm">
            <table class="table table-striped mb-0 align-middle">
                <thead>
                    <tr>
                        <th scope="col">Título</th>
                        <th scope="col">Autor</th>
                        <th scope="col">ISBN</th>
                        <th scope="col">Año</th>
                        <th scope="col" class="text-end">Páginas</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($libros as $libro)
                        <tr>
                            <td>{{ $libro->titulo }}</td>
                            <td>{{ $libro->autor->apellidos }}, {{ $libro->autor->nombre }}</td>
                            <td>{{ $libro->isbn }}</td>
                            <td>{{ $libro->anio_publicacion }}</td>
                            <td class="text-end">{{ $libro->paginas ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
