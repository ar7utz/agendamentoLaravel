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
        Schema::create('agendamentos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cliente_id')->nullable()->index();
            $table->string('nome_completo')->nullable();
            $table->string('email')->nullable();
            $table->string('telefone')->nullable();
            $table->unsignedBigInteger('barbeiro_id')->nullable()->index();
            $table->unsignedBigInteger('servico_id')->nullable()->index();
            $table->date('data_agendada');
            $table->time('hora_inicio')->nullable();
            $table->time('hora_fim')->nullable();
            $table->string('servico');
            $table->string('barbeiro');
            $table->enum('status', ['confirmado', 'cancelado'])->default('confirmado');
            $table->datetime('data_hora_agendada')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agendamentos');
    }
};
