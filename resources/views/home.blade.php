@extends('layouts.app')

@section('title', 'Mi zona')

@section('content')
    <div class="card">
        <div class="card-header">Mi zona</div>
        <div class="card-body">
            <p class="mb-0">
                Hola, {{ auth()->user()->name }}. Has iniciado sesión correctamente.
            </p>
        </div>
    </div>
@endsection
