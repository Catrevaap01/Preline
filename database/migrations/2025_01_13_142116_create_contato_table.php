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
       Schema::create('contato', function (Blueprint $table) {
    $table->id('id_contato');
    $table->string('telefone')->unique();
    $table->string('email')->unique();

    $table->unsignedBigInteger('id_loja');
    $table->foreign('id_loja')->references('id_loja')->on('loja')->onDelete('cascade');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contato');
    }
};
