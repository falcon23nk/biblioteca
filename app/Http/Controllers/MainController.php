<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class MainController extends Controller
{
    /**
     * Portada pública.
     */
    public function index(): View
    {
        return view('index');
    }
}
