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
        Schema::create('endereco_loja', function (Blueprint $table) {
            $table->unsignedBigInteger('id_loja');
            $table->foreign('id_loja')->references('id_loja')->on('loja')->onDelete('cascade');

            $table->unsignedBigInteger('id_endereco');
            $table->foreign('id_endereco')->references('id_endereco')->on('endereco')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('endereco_loja');
    }
};
