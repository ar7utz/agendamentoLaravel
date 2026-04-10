@extends('layout.app')
@section('title', 'Painel do Barbeiro')
@section('content')
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h1 style="margin: 0;">💇 {{ $barbeiro->nome }}</h1>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary btn-small" style="display: inline-block; width: auto;">← Admin</a>
        </div>

        <form method="get" action="{{ route('barbeiro.painel', $barbeiro) }}" class="mb-4">
            <div class="form-group" style="display: flex; gap: 0.5rem; align-items: flex-end;">
                <div style="flex: 1;">
                    <label for="date" style="display: block; margin-bottom: 0.5rem;">📅 Selecione a data:</label>
                    <input id="date" type="date" name="date" value="{{ $selectedDate }}" style="width: 100%;">
                </div>
                <button type="submit" class="btn btn-primary btn-small" style="width: auto;">🔍 Ver agenda</button>
            </div>
        </form>

        <div class="card" style="background-color: #f9f9f9; padding: 1rem;">
            <h2>📋 Atendimentos de {{ \Illuminate\Support\Carbon::parse($selectedDate)->format('d/m/Y') }}</h2>
            <p style="color: #666; font-size: 0.95rem;">Total: <strong>{{ $appointments->count() }}</strong> atendimento(s)</p>
        </div>

        @forelse ($appointments as $appointment)
            <div class="list-item">
                <div class="flex justify-between items-center" style="margin-bottom: 0.5rem;">
                    <div class="list-item-header">
                        ⏰ {{ $appointment->hora_inicio ? \Illuminate\Support\Carbon::parse($appointment->hora_inicio)->format('H:i') : '--:--' }}
                    </div>
                    <span class="text-small" style="background-color: #e8f5e9; padding: 0.25rem 0.75rem; border-radius: 0.25rem; color: #2e7d32;">{{ $appointment->status ?? 'confirmado' }}</span>
                </div>
                <div class="list-item-text">
                    👤 <strong>{{ $appointment->cliente?->nome ?? $appointment->nome_completo }}</strong>
                </div>
                <div class="list-item-text" style="margin-top: 0.35rem;">
                    ✨ {{ $appointment->servico?->nome ?? $appointment->servico }}
                </div>
                @if ($appointment->cliente?->telefone)
                    <div class="list-item-subtitle" style="margin-top: 0.35rem;">
                        📞 {{ $appointment->cliente->telefone }}
                    </div>
                @endif
            </div>
        @empty
            <div class="card" style="background-color: #fff3e0; border-left: 4px solid #ff9800; text-align: center; padding: 2rem 1.5rem;">
                <p style="font-size: 1.1rem; color: #e65100;">📭 Sem atendimentos nesta data.</p>
            </div>
        @endforelse
    </div>
@endsection
