eco<?php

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
        Schema::create('avaliacao', function (Blueprint $table) {
            $table->id("id_avaliacao");
            $table->integer("nota");

            $table->unsignedBigInteger('id_preco')->nullable();
            $table->foreign('id_preco')->references('id_preco')->on('preco')->onDelete('cascade');

            $table->unsignedBigInteger('id_usuario');
            $table->foreign('id_usuario')->references('id_usuario')->on('conta_usuario')->onDelete('cascade');

            $table->unsignedBigInteger('id_loja')->nullable();
            $table->foreign('id_loja')->references('id_loja')->on('loja')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('avaliacao');
    }
};
