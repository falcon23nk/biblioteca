<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use App\Models\Libro;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Panel de administración con el número de autores y de libros.
     */
    public function index(): View
    {
        return view('admin.index', [
            'totalAutores' => Autor::count(),
            'totalLibros'  => Libro::count(),
        ]);
    }
}
