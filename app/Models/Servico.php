<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Servico extends Model
{
    protected $table = 'servicos';

    protected $fillable = [
        'nome',
        'duracao_minutos',
        'ativo',
    ];

    protected $casts = [
        'ativo' => 'boolean',
        'duracao_minutos' => 'integer',
    ];

    public function agendamentos(): HasMany
    {
        return $this->hasMany(Agendamento::class, 'servico_id');
    }
}
