<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Página de inicio del usuario autenticado.
     */
    public function index(): View
    {
        return view('home');
    }
}
