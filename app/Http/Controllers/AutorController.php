<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class AutorController extends Controller
{
    /**
     * Listado de autores ordenado por apellidos y nombre.
     */
    public function index(): View
    {
        $autores = Autor::orderBy('apellidos')->orderBy('nombre')->get();

        return view('autor.index', compact('autores'));
    }

    /**
     * Formulario de alta de autor.
     */
    public function create(): View
    {
        return view('autor.create');
    }

    /**
     * Guarda un autor nuevo.
     */
    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate(
            [
                'nombre'           => ['required', 'string', 'max:100'],
                'apellidos'        => ['required', 'string', 'max:150'],
                'nacionalidad'     => ['nullable', 'string', 'max:60'],
                'fecha_nacimiento' => ['nullable', 'date', 'before:today'],
            ],
            [
                'nombre.required'           => 'El nombre es obligatorio.',
                'nombre.max'                => 'El nombre no puede tener más de 100 caracteres.',
                'apellidos.required'        => 'Los apellidos son obligatorios.',
                'apellidos.max'             => 'Los apellidos no pueden tener más de 150 caracteres.',
                'nacionalidad.max'          => 'La nacionalidad no puede tener más de 60 caracteres.',
                'fecha_nacimiento.date'     => 'La fecha de nacimiento no es una fecha válida.',
                'fecha_nacimiento.before'   => 'La fecha de nacimiento debe ser anterior a hoy.',
            ]
        );

        try {
            Autor::create($datos);
        } catch (QueryException $e) {
            // 23000 = violación de integridad (índice único nombre + apellidos).
            if ($e->getCode() === '23000') {
                return back()
                    ->withInput()
                    ->with('error', 'Ya existe un autor con ese nombre y esos apellidos.');
            }

            return back()
                ->withInput()
                ->with('error', 'No se ha podido guardar el autor por un problema con la base de datos.');
        } catch (Throwable $e) {
            return back()
                ->withInput()
                ->with('error', 'No se ha podido guardar el autor. Inténtalo de nuevo.');
        }

        return redirect()
            ->route('autor.index')
            ->with('success', 'Autor dado de alta correctamente.');
    }
}
