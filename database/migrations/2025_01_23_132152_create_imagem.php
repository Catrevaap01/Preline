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
        Schema::create('imagem_produto', function (Blueprint $table) {
            $table->id("id_imagem");
            $table->string("imagem");

            $table->unsignedBigInteger('id_produto')->nullable();
            $table->foreign('id_produto')->references('id_produto')->on('produto');

            $table->unsignedBigInteger('id_loja')->nullable();
            $table->foreign('id_loja')->references('id_loja')->on('loja');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('imagem');
    }
};
