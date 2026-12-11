<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    /**
     * A dónde se redirige tras iniciar sesión.
     */
    protected $redirectTo = '/home';

    /**
     * El administrador llega a su panel; el resto, a /home.
     */
    protected function redirectTo(): string
    {
        $usuario = auth()->user();

        if ($usuario !== null && $usuario->role === 'admin') {
            return '/admin';
        }

        return '/home';
    }
}
