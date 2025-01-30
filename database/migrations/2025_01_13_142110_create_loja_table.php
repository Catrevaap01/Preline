<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       Schema::create('loja', function (Blueprint $table) {
    $table->id('id_loja');
    $table->string('codigo_loja')->unique();
    $table->string('nome')->unique();
    $table->string('NIF')->unique();
    $table->string('status')->default(false);
    $table->text('descricao');
    $table->string("imagem_perfil")->nullable();

    $table->timestamps();

    // Adicionando um índice para buscas rápidas
    $table->index(['codigo_loja', 'nome']);
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loja');
    }
};
