<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use App\Models\Libro;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class LibroController extends Controller
{
    /**
     * Listado de libros ordenado por título, con su autor cargado.
     */
    public function index(): View
    {
        $libros = Libro::with('autor')->orderBy('titulo')->get();

        return view('libro.index', compact('libros'));
    }

    /**
     * Formulario de alta de libro.
     */
    public function create(): View
    {
        $autores = Autor::orderBy('apellidos')->orderBy('nombre')->get();

        return view('libro.create', compact('autores'));
    }

    /**
     * Guarda un libro nuevo.
     */
    public function store(Request $request): RedirectResponse
    {
        $anioActual = (int) date('Y');

        $datos = $request->validate(
            [
                'autor_id'         => ['required', 'exists:autor,id'],
                'titulo'           => ['required', 'string', 'max:200'],
                'isbn'             => ['required', 'unique:libro,isbn', 'regex:/^(\d{10}|\d{13})$/'],
                'anio_publicacion' => ['required', 'integer', 'min:1000', 'max:' . $anioActual],
                'paginas'          => ['nullable', 'integer', 'min:1'],
                'sinopsis'         => ['nullable', 'string', 'max:2000'],
            ],
            [
                'autor_id.required'         => 'Tienes que elegir un autor.',
                'autor_id.exists'           => 'El autor seleccionado no existe.',
                'titulo.required'           => 'El título es obligatorio.',
                'titulo.max'                => 'El título no puede tener más de 200 caracteres.',
                'isbn.required'             => 'El ISBN es obligatorio.',
                'isbn.unique'               => 'Ya existe un libro con ese ISBN.',
                'isbn.regex'                => 'El ISBN debe tener 10 o 13 dígitos, sin guiones.',
                'anio_publicacion.required' => 'El año de publicación es obligatorio.',
                'anio_publicacion.integer'  => 'El año de publicación debe ser un número entero.',
                'anio_publicacion.min'      => 'El año de publicación no puede ser anterior a 1000.',
                'anio_publicacion.max'      => 'El año de publicación no puede ser posterior a ' . $anioActual . '.',
                'paginas.integer'           => 'El número de páginas debe ser un número entero.',
                'paginas.min'               => 'El número de páginas debe ser como mínimo 1.',
                'sinopsis.max'              => 'La sinopsis no puede tener más de 2000 caracteres.',
            ]
        );

        try {
            Libro::create($datos);
        } catch (QueryException $e) {
            if ($e->getCode() === '23000') {
                return back()
                    ->withInput()
                    ->with('error', 'Ya existe un libro con ese ISBN.');
            }

            return back()
                ->withInput()
                ->with('error', 'No se ha podido guardar el libro por un problema con la base de datos.');
        } catch (Throwable $e) {
            return back()
                ->withInput()
                ->with('error', 'No se ha podido guardar el libro. Inténtalo de nuevo.');
        }

        return redirect()
            ->route('libro.index')
            ->with('success', 'Libro dado de alta correctamente.');
    }
}
