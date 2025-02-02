<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class AdminSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Criando um usuário admin
        $user = DB::table('conta_usuario')->insertGetId([
            'codigo_usuario' => 'codigo123',
            'nome' => 'Administrador Exemplo',
            'email' => 'admin@preline.com',
            'password' => bcrypt('senha123'),
            'tipo_usuario' => 'admin'
        ]);

        // Associando esse usuário como administrador
        DB::table('administrador')->insert([
            'id_usuario' => $user,  // O ID do usuário inserido
            'nivel_acesso' => 1  // Nível de acesso (1, 2, 3, etc.)
        ]);

    }
}
