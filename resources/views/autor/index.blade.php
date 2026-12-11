@extends('layouts.app')

@section('title', 'Autores')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Autores</h1>
        <a href="{{ route('autor.create') }}" class="btn btn-primary">Nuevo autor</a>
    </div>

    @if ($autores->isEmpty())
        <div class="alert alert-info">
            Todavía no hay autores dados de alta.
        </div>
    @else
        <div class="table-responsive bg-white rounded shadow-sm">
            <table class="table table-striped mb-0 align-middle">
                <thead>
                    <tr>
                        <th scope="col">Apellidos</th>
                        <th scope="col">Nombre</th>
                        <th scope="col">Nacionalidad</th>
                        <th scope="col">Fecha de nacimiento</th>
                        <th scope="col" class="text-end">Libros</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($autores as $autor)
                        <tr>
                            <td>{{ $autor->apellidos }}</td>
                            <td>{{ $autor->nombre }}</td>
                            <td>{{ $autor->nacionalidad ?? '—' }}</td>
                            <td>
                                {{ $autor->fecha_nacimiento
                                    ? $autor->fecha_nacimiento->format('d/m/Y')
                                    : '—' }}
                            </td>
                            <td class="text-end">{{ $autor->libros()->count() }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
