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
        Schema::create('endereco_cidade', function (Blueprint $table) {
            $table->unsignedBigInteger('id_cidade');
            $table->foreign('id_cidade')->references('id_cidade')->on('cidade')->onDelete('cascade');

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
        Schema::dropIfExists('endereco_cidade');
    }
};
