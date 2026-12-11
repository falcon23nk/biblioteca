@extends('layouts.app')

@section('title', 'Minibiblioteca')

@section('content')
    <div class="p-5 bg-white rounded shadow-sm">
        <h1 class="mb-3">Minibiblioteca del barrio</h1>

        <p class="lead mb-4">
            Catálogo de autores y libros de la biblioteca. En esta primera fase
            el catálogo lo gestiona el administrador desde su panel.
        </p>

        @guest
            <a href="{{ route('login') }}" class="btn btn-primary">Iniciar sesión</a>
        @else
            @if (auth()->user()->role === 'admin')
                <a href="{{ route('admin.index') }}" class="btn btn-primary">
                    Ir al panel de administración
                </a>
            @else
                <a href="{{ route('home') }}" class="btn btn-primary">Mi zona</a>
            @endif
        @endguest
    </div>
@endsection
