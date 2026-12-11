@if (session('success'))
    <div class="alert alert-success" role="alert">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger" role="alert">
        {{ session('error') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-warning" role="alert">
        Revisa los datos del formulario: hay {{ $errors->count() }}
        {{ $errors->count() === 1 ? 'error' : 'errores' }}.
    </div>
@endif
