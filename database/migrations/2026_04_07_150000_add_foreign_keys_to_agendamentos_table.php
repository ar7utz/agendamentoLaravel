<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('agendamentos')) {
            return;
        }

        Schema::table('agendamentos', function (Blueprint $table) {
            if (! Schema::hasColumn('agendamentos', 'cliente_id')) {
                $table->unsignedBigInteger('cliente_id')->nullable()->after('id');
            }

            if (! Schema::hasColumn('agendamentos', 'hora_inicio')) {
                $table->time('hora_inicio')->nullable()->after('data_agendada');
            }

            if (! Schema::hasColumn('agendamentos', 'hora_fim')) {
                $table->time('hora_fim')->nullable()->after('hora_inicio');
            }

            if (! Schema::hasColumn('agendamentos', 'status')) {
                $table->enum('status', ['confirmado', 'cancelado'])->default('confirmado')->after('hora_fim');
            }
        });

        if (Schema::hasColumn('agendamentos', 'data_hora_agendada')) {
            DB::statement("UPDATE agendamentos SET hora_inicio = TIME(data_hora_agendada) WHERE hora_inicio IS NULL AND data_hora_agendada IS NOT NULL");
            DB::statement("UPDATE agendamentos SET hora_fim = ADDTIME(TIME(data_hora_agendada), '00:30:00') WHERE hora_fim IS NULL AND data_hora_agendada IS NOT NULL");
        }

        DB::statement("UPDATE agendamentos SET hora_inicio = '09:00:00' WHERE hora_inicio IS NULL");
        DB::statement("UPDATE agendamentos SET hora_fim = ADDTIME(hora_inicio, '00:30:00') WHERE hora_fim IS NULL");

        if (Schema::hasTable('clientes')) {
            $legacyAppointments = DB::table('agendamentos')
                ->select('id', 'nome_completo', 'email', 'telefone')
                ->whereNull('cliente_id')
                ->get();

            foreach ($legacyAppointments as $legacyAppointment) {
                $existingCustomerId = null;

                if (! empty($legacyAppointment->email)) {
                    $existingCustomerId = DB::table('clientes')->where('email', $legacyAppointment->email)->value('id');
                }

                if (! $existingCustomerId) {
                    $existingCustomerId = DB::table('clientes')->insertGetId([
                        'nome' => $legacyAppointment->nome_completo ?: 'Cliente',
                        'telefone' => $legacyAppointment->telefone,
                        'email' => $legacyAppointment->email,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                DB::table('agendamentos')
                    ->where('id', $legacyAppointment->id)
                    ->update(['cliente_id' => $existingCustomerId]);
            }
        }

        DB::statement('UPDATE agendamentos SET status = "confirmado" WHERE status IS NULL');

        if (Schema::hasTable('clientes') && ! $this->constraintExists('agendamentos_cliente_id_foreign')) {
            Schema::table('agendamentos', function (Blueprint $table) {
                $table->foreign('cliente_id')->references('id')->on('clientes')->cascadeOnDelete();
            });
        }

        if (Schema::hasTable('barbeiros') && ! $this->constraintExists('agendamentos_barbeiro_id_foreign')) {
            Schema::table('agendamentos', function (Blueprint $table) {
                $table->foreign('barbeiro_id')->references('id')->on('barbeiros')->nullOnDelete();
            });
        }

        if (Schema::hasTable('servicos') && ! $this->constraintExists('agendamentos_servico_id_foreign')) {
            Schema::table('agendamentos', function (Blueprint $table) {
                $table->foreign('servico_id')->references('id')->on('servicos')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('agendamentos')) {
            return;
        }

        if ($this->constraintExists('agendamentos_cliente_id_foreign')) {
            Schema::table('agendamentos', function (Blueprint $table) {
                $table->dropForeign(['cliente_id']);
            });
        }

        if ($this->constraintExists('agendamentos_barbeiro_id_foreign')) {
            Schema::table('agendamentos', function (Blueprint $table) {
                $table->dropForeign(['barbeiro_id']);
            });
        }

        if ($this->constraintExists('agendamentos_servico_id_foreign')) {
            Schema::table('agendamentos', function (Blueprint $table) {
                $table->dropForeign(['servico_id']);
            });
        }
    }

    private function constraintExists(string $constraintName): bool
    {
        $connection = DB::getDatabaseName();

        return DB::table('information_schema.TABLE_CONSTRAINTS')
            ->where('CONSTRAINT_SCHEMA', $connection)
            ->where('TABLE_NAME', 'agendamentos')
            ->where('CONSTRAINT_NAME', $constraintName)
            ->exists();
    }
};
