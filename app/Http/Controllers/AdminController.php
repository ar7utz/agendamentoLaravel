<?php

namespace App\Http\Controllers;

use App\Models\Agendamento;
use App\Models\Barbeiro;
use App\Models\ConfiguracaoBarbearia;
use App\Models\Servico;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(Request $request): View
    {
        $configuracao = ConfiguracaoBarbearia::query()->firstOrCreate([], [
            'dias_funcionamento' => [1, 2, 3, 4, 5, 6],
            'hora_abertura' => '09:00',
            'hora_fechamento' => '18:00',
            'intervalo_minutos' => 30,
        ]);

        $today = now()->startOfDay();
        $weekStart = now()->startOfWeek();
        $weekEnd = now()->endOfWeek();
        $monthStart = now()->startOfMonth();
        $monthEnd = now()->endOfMonth();

        $appointmentsToday = $this->appointmentsBetween($today, now()->endOfDay());
        $appointmentsWeek = $this->appointmentsBetween($weekStart, $weekEnd);
        $appointmentsMonth = $this->appointmentsBetween($monthStart, $monthEnd);

        $selectedMonth = str_pad((string) ($request->integer('month') ?: now()->month), 2, '0', STR_PAD_LEFT);
        $selectedYear = $request->integer('year') ?: now()->year;

        return view('admin.painel', [
            'barbeiros' => Barbeiro::query()->orderBy('nome')->get(),
            'servicos' => Servico::query()->orderBy('nome')->get(),
            'appointmentsToday' => $appointmentsToday,
            'appointmentsWeek' => $appointmentsWeek,
            'appointmentsMonth' => $appointmentsMonth,
            'selectedMonth' => $selectedMonth,
            'selectedYear' => $selectedYear,
            'diasFuncionamento' => $configuracao->dias_funcionamento ?? [],
            'configuracao' => $configuracao,
        ]);
    }

    public function updateWorkingDays(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'dias_funcionamento' => ['required', 'array', 'min:1'],
            'dias_funcionamento.*' => ['integer', 'min:0', 'max:6'],
            'hora_abertura' => ['required', 'date_format:H:i'],
            'hora_fechamento' => ['required', 'date_format:H:i', 'after:hora_abertura'],
            'intervalo_minutos' => ['required', 'integer', 'min:10', 'max:120'],
        ]);

        $dias = collect($validated['dias_funcionamento'])
            ->map(fn ($day) => (int) $day)
            ->unique()
            ->sort()
            ->values()
            ->all();

        $configuracao = ConfiguracaoBarbearia::query()->firstOrNew();
        $configuracao->dias_funcionamento = $dias;
        $configuracao->hora_abertura = $validated['hora_abertura'];
        $configuracao->hora_fechamento = $validated['hora_fechamento'];
        $configuracao->intervalo_minutos = (int) $validated['intervalo_minutos'];
        $configuracao->save();

        return back()->with('success', 'Configuração da barbearia salva com sucesso.');
    }

    public function storeBarber(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:barbeiros,email'],
        ]);

        Barbeiro::query()->create([
            'nome' => $validated['nome'],
            'email' => $validated['email'],
            'ativo' => true,
        ]);

        return back()->with('success', 'Barbeiro adicionado com sucesso.');
    }

    public function updateBarber(Request $request, Barbeiro $barbeiro): RedirectResponse
    {
        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'ativo' => ['nullable', 'boolean'],
        ]);

        $barbeiro->update([
            'nome' => $validated['nome'],
            'ativo' => (bool) ($validated['ativo'] ?? false),
        ]);

        return back()->with('success', 'Barbeiro atualizado com sucesso.');
    }

    public function destroyBarber(Barbeiro $barbeiro): RedirectResponse
    {
        $barbeiro->delete();

        return back()->with('success', 'Barbeiro removido com sucesso.');
    }

    public function storeService(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'duracao_minutos' => ['required', 'integer', 'min:10', 'max:240'],
        ]);

        Servico::query()->create([
            'nome' => $validated['nome'],
            'duracao_minutos' => $validated['duracao_minutos'],
            'ativo' => true,
        ]);

        return back()->with('success', 'Serviço adicionado com sucesso.');
    }

    public function updateService(Request $request, Servico $servico): RedirectResponse
    {
        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'duracao_minutos' => ['required', 'integer', 'min:10', 'max:240'],
            'ativo' => ['nullable', 'boolean'],
        ]);

        $servico->update([
            'nome' => $validated['nome'],
            'duracao_minutos' => $validated['duracao_minutos'],
            'ativo' => (bool) ($validated['ativo'] ?? false),
        ]);

        return back()->with('success', 'Serviço atualizado com sucesso.');
    }

    public function destroyService(Servico $servico): RedirectResponse
    {
        $servico->delete();

        return back()->with('success', 'Serviço removido com sucesso.');
    }

    private function appointmentsBetween(Carbon $start, Carbon $end)
    {
        return Agendamento::query()
            ->with(['cliente', 'barbeiro', 'servico'])
            ->whereBetween('data_agendada', [$start->toDateString(), $end->toDateString()])
            ->orderBy('data_agendada')
            ->orderBy('hora_inicio')
            ->get()
            ->groupBy(function ($appointment) {
                return Carbon::parse($appointment->data_agendada)->format('d/m/Y');
            });
    }
}
