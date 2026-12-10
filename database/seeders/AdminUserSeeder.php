<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Crea el administrador leyendo los datos del .env.
     */
    public function run(): void
    {
        $nombre   = env('ADMIN_NAME', 'Administrador');
        $email    = env('ADMIN_EMAIL', 'admin@biblioteca.test');
        $password = env('ADMIN_PASSWORD', 'cambiame');

        User::updateOrCreate(
            ['email' => $email],
            [
                'name'     => $nombre,
                'password' => Hash::make($password),
                'role'     => 'admin',
            ]
        );
    }
}
