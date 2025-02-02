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
        Schema::create('dispositivo_auth', function (Blueprint $table) {
            $table->id('id_dispositivo_auth');
            $table->string('token', 255)->unique();  // Tornando o token único
            $table->string('dispositivo', 255);
            $table->string('sistema_operativo', 255);
            $table->string('idioma', 255);
            $table->string('pais', 255);
            $table->string('ciudad', 255);

            // Relacionamento com o usuário normal
            $table->unsignedBigInteger('id_admin')->nullable();
            $table->foreign('id_admin')->references('id_admin')->on('admin')->onDelete('cascade');

            // Relacionamento com o usuário loja
            $table->unsignedBigInteger('id_usuario_loja')->nullable();
            $table->foreign('id_usuario_loja')->references('id_usuario_loja')->on('usuario_loja')->onDelete('cascade');

            $table->timestamps();

            // Garantir que ao menos um dos dois campos seja preenchido, mas não ambos
            //$table->check('id_admin IS NOT NULL OR id_usuario_loja IS NOT NULL');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dispositivo_auth');
    }
};
