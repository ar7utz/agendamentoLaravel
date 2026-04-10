<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('barbearia_config') && ! Schema::hasTable('configuracoes_barbearia')) {
            Schema::rename('barbearia_config', 'configuracoes_barbearia');
        }

        if (Schema::hasTable('configuracoes_barbearia')) {
            Schema::table('configuracoes_barbearia', function (Blueprint $table) {
                if (! Schema::hasColumn('configuracoes_barbearia', 'dias_funcionamento')) {
                    $table->json('dias_funcionamento')->nullable();
                }

                if (! Schema::hasColumn('configuracoes_barbearia', 'hora_abertura')) {
                    $table->time('hora_abertura')->default('09:00');
                }

                if (! Schema::hasColumn('configuracoes_barbearia', 'hora_fechamento')) {
                    $table->time('hora_fechamento')->default('18:00');
                }

                if (! Schema::hasColumn('configuracoes_barbearia', 'intervalo_minutos')) {
                    $table->unsignedSmallInteger('intervalo_minutos')->default(30);
                }
            });

            return;
        }

        Schema::create('configuracoes_barbearia', function (Blueprint $table) {
            $table->id();
            $table->json('dias_funcionamento');
            $table->time('hora_abertura')->default('09:00');
            $table->time('hora_fechamento')->default('18:00');
            $table->unsignedSmallInteger('intervalo_minutos')->default(30);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('configuracoes_barbearia');
    }
};
