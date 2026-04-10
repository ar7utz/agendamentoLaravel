<?php

namespace App\Http\Controllers;

use App\Models\Agendamento;
use App\Models\Barbeiro;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BarberPanelController extends Controller
{
    public function show(Request $request, Barbeiro $barbeiro): View
    {
        $date = $request->input('date', now()->toDateString());

        $appointments = Agendamento::query()
            ->with(['cliente', 'servico'])
            ->where('barbeiro_id', $barbeiro->id)
            ->whereDate('data_agendada', $date)
            ->orderBy('hora_inicio')
            ->get();

        return view('barbeiro.painel', [
            'barbeiro' => $barbeiro,
            'appointments' => $appointments,
            'selectedDate' => Carbon::parse($date)->toDateString(),
        ]);
    }
}
