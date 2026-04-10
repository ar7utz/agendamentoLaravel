<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConfiguracaoBarbearia extends Model
{
    protected $table = 'configuracoes_barbearia';

    protected $fillable = [
        'dias_funcionamento',
        'hora_abertura',
        'hora_fechamento',
        'intervalo_minutos',
    ];

    protected $casts = [
        'dias_funcionamento' => 'array',
    ];
}
