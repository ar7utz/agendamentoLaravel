<?php

namespace App\Http\Controllers;

use App\Models\Agendamento;
use App\Models\Barbeiro;
use App\Models\Cliente;
use App\Models\ConfiguracaoBarbearia;
use App\Models\Servico;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function create(): View
    {
        $barbeiros = Barbeiro::query()->where('ativo', true)->orderBy('nome')->get();
        $servicos = Servico::query()->where('ativo', true)->orderBy('nome')->get();

        return view('agendamento', [
            'barbeiros' => $barbeiros,
            'servicos' => $servicos,
        ]);
    }

    public function availableDates(): JsonResponse
    {
        $dates = collect();
        $inicio = now()->startOfDay();

        for ($i = 0; $i < 60; $i++) {
            $date = $inicio->copy()->addDays($i);
            $schedule = $this->montarAgendaDoDia($date);

            $temVaga = $schedule->contains(fn ($item) => count($item['horarios']) > 0);

            if ($temVaga) {
                $dates->push([
                    'value' => $date->toDateString(),
                    'label' => $date->format('d/m/Y'),
                ]);
            }
        }

        return response()->json($dates);
    }

    public function availableScheduleByDate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'date' => ['required', 'date'],
        ]);

        $schedule = $this->montarAgendaDoDia(Carbon::parse($validated['date']));

        return response()->json($schedule);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nome_completo' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'telefone' => ['required', 'string', 'max:20'],
            'servico_id' => ['required', 'exists:servicos,id'],
            'barbeiro_id' => ['required', 'exists:barbeiros,id'],
            'data_agendada' => ['required', 'date'],
            'hora_agendada' => ['required', 'date_format:H:i'],
        ]);

        $service = Servico::query()->findOrFail($validated['servico_id']);
        $barber = Barbeiro::query()->findOrFail($validated['barbeiro_id']);
        $appointmentDate = Carbon::parse($validated['data_agendada']);
        $appointmentStart = Carbon::parse($validated['data_agendada'] . ' ' . $validated['hora_agendada'])->seconds(0);
        $appointmentEnd = $appointmentStart->copy()->addMinutes((int) $service->duracao_minutos);

        $timesDisponiveis = $this->montarAgendaDoDia(Carbon::parse($validated['data_agendada']))
            ->firstWhere('barbeiro_id', $barber->id)['horarios'] ?? [];

        $slotExists = collect($timesDisponiveis)->contains(fn ($slot) => $slot['value'] === $validated['hora_agendada']);

        $alreadyBooked = Agendamento::query()
            ->where('barbeiro_id', $barber->id)
            ->whereDate('data_agendada', $appointmentDate->toDateString())
            ->where('hora_inicio', $validated['hora_agendada'])
            ->exists();

        if (! $slotExists || $alreadyBooked) {
            return back()
                ->withInput()
                ->withErrors(['hora_agendada' => 'Este horário não está mais disponível para este barbeiro.']);
        }

        $cliente = Cliente::query()->updateOrCreate(
            ['email' => $validated['email']],
            [
                'nome' => $validated['nome_completo'],
                'telefone' => $validated['telefone'],
            ]
        );

        Agendamento::query()->create([
            'cliente_id' => $cliente->id,
            'nome_completo' => $validated['nome_completo'],
            'email' => $validated['email'],
            'telefone' => $validated['telefone'],
            'servico' => $service->nome,
            'barbeiro' => $barber->nome,
            'data_agendada' => $appointmentDate->toDateString(),
            'hora_inicio' => $validated['hora_agendada'],
            'hora_fim' => $appointmentEnd->format('H:i'),
            'status' => 'confirmado',
            'barbeiro_id' => $barber->id,
            'servico_id' => $service->id,
        ]);

        return redirect()->route('agendamento.create')->with('success', 'Agendamento salvo com sucesso.');
    }

    private function montarAgendaDoDia(Carbon $data)
    {
        $configuracao = ConfiguracaoBarbearia::query()->firstOrCreate([], [
            'dias_funcionamento' => [1, 2, 3, 4, 5, 6],
            'hora_abertura' => '09:00',
            'hora_fechamento' => '18:00',
            'intervalo_minutos' => 30,
        ]);
        $diasFuncionamento = collect($configuracao?->dias_funcionamento ?? [])->map(fn ($day) => (int) $day)->all();

        if (! in_array($data->dayOfWeek, $diasFuncionamento, true)) {
            return collect();
        }

        $horaAbertura = $configuracao?->hora_abertura ?? '09:00';
        $horaFechamento = $configuracao?->hora_fechamento ?? '18:00';
        $intervalo = (int) ($configuracao?->intervalo_minutos ?? 30);

        $inicio = Carbon::parse($data->format('Y-m-d') . ' ' . $horaAbertura);
        $fim = Carbon::parse($data->format('Y-m-d') . ' ' . $horaFechamento);

        $todosHorarios = collect();
        for ($slot = $inicio->copy(); $slot->lt($fim); $slot->addMinutes($intervalo)) {
            $todosHorarios->push($slot->format('H:i'));
        }

        $agendamentosDia = Agendamento::query()
            ->whereDate('data_agendada', $data->toDateString())
            ->get(['barbeiro_id', 'hora_inicio'])
            ->groupBy('barbeiro_id')
            ->map(fn ($items) => $items->map(fn ($a) => substr((string) $a->hora_inicio, 0, 5))->all());

        return Barbeiro::query()
            ->where('ativo', true)
            ->orderBy('nome')
            ->get()
            ->map(function ($barbeiro) use ($todosHorarios, $agendamentosDia) {
                $ocupados = $agendamentosDia->get($barbeiro->id, []);

                return [
                    'barbeiro_id' => $barbeiro->id,
                    'barbeiro_nome' => $barbeiro->nome,
                    'horarios' => $todosHorarios
                        ->reject(fn ($hora) => in_array($hora, $ocupados, true))
                        ->map(fn ($hora) => ['value' => $hora, 'label' => $hora])
                        ->values()
                        ->all(),
                ];
            })
            ->filter(fn ($item) => count($item['horarios']) > 0)
            ->values();
    }
}
