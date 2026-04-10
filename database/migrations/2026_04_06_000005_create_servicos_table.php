<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('servicos')) {
            Schema::create('servicos', function (Blueprint $table) {
                $table->id();
                $table->string('nome');
                $table->unsignedSmallInteger('duracao_minutos')->default(30);
                $table->decimal('preco', 10, 2)->default(0);
                $table->boolean('ativo')->default(true);
                $table->timestamps();
            });

            return;
        }

        Schema::table('servicos', function (Blueprint $table) {
            if (! Schema::hasColumn('servicos', 'duracao_minutos')) {
                $table->unsignedSmallInteger('duracao_minutos')->default(30);
            }

            if (! Schema::hasColumn('servicos', 'preco')) {
                $table->decimal('preco', 10, 2)->default(0);
            }

            if (! Schema::hasColumn('servicos', 'ativo')) {
                $table->boolean('ativo')->default(true);
            }
        });

        if (Schema::hasColumn('servicos', 'duracao')) {
            DB::statement('UPDATE servicos SET duracao_minutos = duracao WHERE duracao_minutos IS NULL OR duracao_minutos = 30');
            Schema::table('servicos', function (Blueprint $table) {
                $table->dropColumn('duracao');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('servicos');
    }
};
