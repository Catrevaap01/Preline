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
        Schema::create('preco', function (Blueprint $table) {
            $table->id("id_preco");
            $table->string("codigo_preco")->unique();
            $table->double("preco");
            $table->unsignedInteger("quantidade_estoque");
            $table->boolean("disponibilidade");
            $table->string('decricacao')->nullable();

            $table->unsignedBigInteger('id_produto');
            $table->foreign('id_produto')->references('id_produto')->on('produto')->onDelete('cascade');

            $table->unsignedBigInteger('id_loja');
            $table->foreign('id_loja')->references('id_loja')->on('loja')->onDelete('cascade');

            $table->timestamps();

            $table->index(['preco','codigo_preco','id_produto','id_loja']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('preco');
    }
};
