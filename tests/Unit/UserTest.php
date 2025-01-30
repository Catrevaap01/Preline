<?php

namespace Tests\Unit;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\TestCase;
use App\Contracts\CodigoGerador;
use App\Traits\Gerador;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UserTest extends TestCase
{
    use Gerador;
    /**
     * Testa se a senha é criptografada corretamente.
     *
     * @return void
     */
    /*public function testPasswordSetterEncryptsPassword()
    {
        // Cria um novo usuário
        $user = new User();

        // Define uma senha
        $password = 'senha123';

        // Usa o setter para atribuir a senha
        $user->password = $password;

        dump($user->password);

        // Verifica se a senha foi criptografada corretamente (não deve ser a mesma)
        $this->assertNotEquals($password, $user->password);

        // Verifica se a senha criptografada corresponde à senha original usando o Hash
        $this->assertTrue(Hash::check($password, $user->password));
    }*/

    /**
     * Testa se a classe User implementa a interface CodigoGerador
     *
     * @return void
     */
    public function testGerarCodigoImplementado()
    {
        // Cria uma instância do usuário
        $user = new User();

        // Verifica se a classe implementa a interface CodigoGerador
        //$this->assertInstanceOf(CodigoGerador::class, $user);

        // Verifica se o método gerarCodigo existe
        $codigo = $this->gerarCodigo($user, 'codigo_usuario', 'US');

        dump($codigo);

        // Verifica se o código gerado não está vazio
        //$this->assertNotEmpty($codigo);
    }
}
