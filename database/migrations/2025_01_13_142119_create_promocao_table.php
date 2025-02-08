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
       Schema::create('promocao', function (Blueprint $table) {
    $table->id('id_promocao');
    $table->datetime('data_inicio');
    $table->datetime('data_fim');

    $table->unsignedBigInteger('id_preco');
    $table->foreign('id_preco')->references('id_preco')->on('preco')->onDelete('cascade');

    $table->string('codigo_promocao');
    $table->decimal('novo_preco', 8, 2);
    $table->decimal('antigo_preco', 8, 2);
    $table->integer('quantidade');
    $table->text('descricao')->nullable();
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promocao');
    }
};
