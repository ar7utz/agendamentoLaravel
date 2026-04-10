<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Agendamento extends Model
{
    protected $table = 'agendamentos';

    protected $fillable = [
        'cliente_id',
        'servico',
        'barbeiro',
        'data_agendada',
        'hora_inicio',
        'hora_fim',
        'status',
        'barbeiro_id',
        'servico_id',
    ];

    protected $casts = [
        'data_agendada' => 'date',
        'hora_inicio' => 'string',
        'hora_fim' => 'string',
    ];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function barbeiro(): BelongsTo
    {
        return $this->belongsTo(Barbeiro::class, 'barbeiro_id');
    }

    public function servico(): BelongsTo
    {
        return $this->belongsTo(Servico::class, 'servico_id');
    }

    public function getNomeCompletoAttribute(): string
    {
        return (string) ($this->cliente?->nome ?? 'Cliente');
    }

    public function getDataHoraAgendadaAttribute(): ?Carbon
    {
        if (! $this->data_agendada || ! $this->hora_inicio) {
            return null;
        }

        return Carbon::parse($this->data_agendada->format('Y-m-d') . ' ' . substr((string) $this->hora_inicio, 0, 5));
    }
}
