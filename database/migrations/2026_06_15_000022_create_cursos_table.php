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
    Schema::create('cursos', function (Blueprint $table) {
        $table->id();
        $table->string('titulo');       // Nome do curso (ex: Programação Web)
        $table->text('descricao');     // Resumo do que será ensinado
        $table->integer('carga_horaria'); // Quantidade de horas
        $table->timestamps();          // Cria as colunas created_at e updated_at
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cursos');
    }
};
