<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LojaSeeder extends Seeder{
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

        // Associando esse usuário como usuário loja
        DB::table('usuario_loja')->insert([
            'id_usuario' => $user,        // ID do usuário (ex: gestor)
            'id_loja' => 1,           // ID da loja (ex: loja 1)
            'nivel_acesso' => 2,      // Nível de acesso 2 (ex: gestor)
        ]);
    }
}
