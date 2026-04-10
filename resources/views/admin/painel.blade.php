@extends('layout.app')
@section('title', 'Painel Administrativo')
@section('content')
    <div class="card">
        <h1>🔧 Painel Administrativo</h1>
        <a href="{{ route('agendamento.create') }}" class="btn btn-secondary btn-small" style="display: inline-block;">← Voltar para agendamento</a>

        @if (session('success'))
            <div class="alert alert-success mt-2">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error mt-2">
                <strong>❌ Erros:</strong>
                <ul style="margin-top: 0.5rem; margin-left: 1.25rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Resumo de Agendamentos -->
        <div class="card mt-4">
            <h2>📊 Resumo de Agendamentos</h2>

            <h3>📅 Hoje ({{ now()->format('d/m/Y') }}) - {{ $appointmentsToday->flatten()->count() }} agendamentos</h3>
            @forelse ($appointmentsToday as $day => $items)
                <div class="list-item">
                    <div class="list-item-header">{{ $day }}</div>
                    <ul class="list-unstyled" style="margin-left: 0;">
                        @foreach ($items as $item)
                            <li class="text-small" style="padding: 0.35rem 0; line-height: 1.4;">
                                <strong>{{ $item->cliente?->nome ?? $item->nome_completo }}</strong> |
                                ⏰ {{ $item->hora_inicio ? \Illuminate\Support\Carbon::parse($item->hora_inicio)->format('H:i') : '--:--' }} |
                                💇 {{ $item->barbeiro?->nome ?? $item->barbeiro }} |
                                ✨ {{ $item->servico?->nome ?? $item->servico }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @empty
                <p class="text-muted">Nenhum agendamento hoje.</p>
            @endforelse

            <h3 class="mt-4">📈 Esta semana - {{ $appointmentsWeek->flatten()->count() }} agendamentos</h3>
            @forelse ($appointmentsWeek as $day => $items)
                <div class="list-item" style="padding: 0.75rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span class="list-item-header">{{ $day }}</span>
                        <span class="text-small" style="background-color: #e3f2fd; padding: 0.25rem 0.75rem; border-radius: 0.25rem; color: #1976d2;">{{ $items->count() }} agendamento(s)</span>
                    </div>
                </div>
            @empty
                <p class="text-muted">Nenhum agendamento esta semana.</p>
            @endforelse

            <h3 class="mt-4">📆 Este mês - {{ $appointmentsMonth->flatten()->count() }} agendamentos</h3>
            @forelse ($appointmentsMonth as $day => $items)
                <div class="list-item" style="padding: 0.75rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span class="list-item-header">{{ $day }}</span>
                        <span class="text-small" style="background-color: #f3e5f5; padding: 0.25rem 0.75rem; border-radius: 0.25rem; color: #7b1fa2;">{{ $items->count() }} agendamento(s)</span>
                    </div>
                </div>
            @empty
                <p class="text-muted">Nenhum agendamento este mês.</p>
            @endforelse
        </div>

        <!-- Configurações da Barbearia -->
        <div class="card mt-4">
            <h2>⚙️ Configuração da Barbearia</h2>
            <form action="{{ route('admin.settings.working-days.update') }}" method="post">
                @csrf

                <div class="form-group">
                    <label>📅 Dias de funcionamento:</label>
                    <div style="display: grid; gap: 0.75rem; margin-top: 0.75rem;">
                        <div class="form-check">
                            <input type="checkbox" id="day1" name="dias_funcionamento[]" value="1" @checked(in_array(1, $diasFuncionamento, true))>
                            <label for="day1">Segunda-feira</label>
                        </div>
                        <div class="form-check">
                            <input type="checkbox" id="day2" name="dias_funcionamento[]" value="2" @checked(in_array(2, $diasFuncionamento, true))>
                            <label for="day2">Terça-feira</label>
                        </div>
                        <div class="form-check">
                            <input type="checkbox" id="day3" name="dias_funcionamento[]" value="3" @checked(in_array(3, $diasFuncionamento, true))>
                            <label for="day3">Quarta-feira</label>
                        </div>
                        <div class="form-check">
                            <input type="checkbox" id="day4" name="dias_funcionamento[]" value="4" @checked(in_array(4, $diasFuncionamento, true))>
                            <label for="day4">Quinta-feira</label>
                        </div>
                        <div class="form-check">
                            <input type="checkbox" id="day5" name="dias_funcionamento[]" value="5" @checked(in_array(5, $diasFuncionamento, true))>
                            <label for="day5">Sexta-feira</label>
                        </div>
                        <div class="form-check">
                            <input type="checkbox" id="day6" name="dias_funcionamento[]" value="6" @checked(in_array(6, $diasFuncionamento, true))>
                            <label for="day6">Sábado</label>
                        </div>
                        <div class="form-check">
                            <input type="checkbox" id="day0" name="dias_funcionamento[]" value="0" @checked(in_array(0, $diasFuncionamento, true))>
                            <label for="day0">Domingo</label>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <div class="form-group">
                        <label for="hora_abertura">🔓 Hora de abertura</label>
                        <input type="time" id="hora_abertura" name="hora_abertura" value="{{ $configuracao->hora_abertura }}" required>
                    </div>
                    <div class="form-group">
                        <label for="hora_fechamento">🔒 Hora de fechamento</label>
                        <input type="time" id="hora_fechamento" name="hora_fechamento" value="{{ $configuracao->hora_fechamento }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="intervalo_minutos">⏱️ Intervalo entre horários (minutos)</label>
                    <input type="number" id="intervalo_minutos" name="intervalo_minutos" min="10" max="120" value="{{ $configuracao->intervalo_minutos }}" required>
                </div>

                <button type="submit" class="btn btn-primary btn-block">💾 Salvar Configuração</button>
            </form>
        </div>

        <!-- Gerenciar Barbeiros -->
        <div class="card mt-4">
            <h2>💇 Gerenciar Barbeiros</h2>

            <form action="{{ route('admin.barbers.store') }}" method="post" class="mb-4">
                @csrf
                <div class="form-group">
                    <label for="barber_name">Novo barbeiro:</label>
                    <input type="text" id="nome_barbeiro" name="nome" placeholder="Ex: João Silva" required>
                    <label for="email_barbeiro">Email:</label>
                    <input type="email" id="email_barbeiro" name="email" placeholder="Ex: joao.silva@example.com" required>
                    <button type="submit" class="btn btn-success btn-small btn-block mt-2">➕ Adicionar</button>
                </div>
            </form>

            @forelse ($barbeiros as $barbeiro)
                <div class="list-item">
                    <form action="{{ route('admin.barbers.update', $barbeiro) }}" method="post" style="margin-bottom: 0.75rem;">
                        @csrf
                        @method('put')
                        <div style="display: flex; gap: 0.5rem; align-items: center;">
                            <input type="text" name="nome" value="{{ $barbeiro->nome }}" placeholder="Nome" style="flex: 1;" required>
                            <div class="form-check">
                                <input type="checkbox" id="ativo_{{ $barbeiro->id }}" name="ativo" value="1" @checked($barbeiro->ativo)>
                                <label for="ativo_{{ $barbeiro->id }}" style="margin: 0;">Ativo</label>
                            </div>
                        </div>
                        <div style="display: flex; gap: 0.5rem; margin-top: 0.5rem;">
                            <button type="submit" class="btn btn-secondary btn-small" style="flex: 1;">💾 Salvar</button>
                            <a href="{{ route('barbeiro.painel', $barbeiro) }}" class="btn btn-small" style="background-color: #17a2b8; color: #fff;">📱 Painel</a>
                        </div>
                    </form>

                    <form action="{{ route('admin.barbers.destroy', $barbeiro) }}" method="post">
                        @csrf
                        @method('delete')
                        <button type="submit" class="btn btn-danger btn-small btn-block" onclick="return confirm('Tem certeza?')" style="margin-top: 0.5rem;">🗑️ Excluir</button>
                    </form>
                </div>
            @empty
                <p class="text-muted">Nenhum barbeiro cadastrado.</p>
            @endforelse
        </div>

        <!-- Gerenciar Serviços -->
        <div class="card mt-4 mb-4">
            <h2>✨ Gerenciar Serviços</h2>

            <form action="{{ route('admin.services.store') }}" method="post" class="mb-4">
                @csrf
                <div class="form-group">
                    <label for="service_name">Novo serviço:</label>
                    <input type="text" id="service_name" name="nome" placeholder="Ex: Corte de cabelo" required>
                </div>
                <div class="form-group">
                    <label for="duracao_minutos">Duração (minutos):</label>
                    <input type="number" id="duracao_minutos" name="duracao_minutos" min="10" max="240" value="30" required>
                </div>
                <button type="submit" class="btn btn-success btn-block">➕ Adicionar Serviço</button>
            </form>

            @forelse ($servicos as $servico)
                <div class="list-item">
                    <form action="{{ route('admin.services.update', $servico) }}" method="post" style="margin-bottom: 0.75rem;">
                        @csrf
                        @method('put')
                        <div class="form-group" style="margin-bottom: 0.75rem;">
                            <label style="margin-bottom: 0.35rem;">Nome:</label>
                            <input type="text" name="nome" value="{{ $servico->nome }}" placeholder="Nome do serviço" required>
                        </div>
                        <div class="form-group" style="margin-bottom: 0.75rem;">
                            <label style="margin-bottom: 0.35rem;">Duração (min):</label>
                            <input type="number" name="duracao_minutos" min="10" max="240" value="{{ $servico->duracao_minutos }}" required>
                        </div>
                        <div class="form-check" style="margin-bottom: 0.75rem;">
                            <input type="checkbox" id="ativo_servico_{{ $servico->id }}" name="ativo" value="1" @checked($servico->ativo)>
                            <label for="ativo_servico_{{ $servico->id }}">Ativo</label>
                        </div>
                        <button type="submit" class="btn btn-secondary btn-block">💾 Salvar</button>
                    </form>

                    <form action="{{ route('admin.services.destroy', $servico) }}" method="post">
                        @csrf
                        @method('delete')
                        <button type="submit" class="btn btn-danger btn-block" onclick="return confirm('Tem certeza?')">🗑️ Excluir</button>
                    </form>
                </div>
            @empty
                <p class="text-muted">Nenhum serviço cadastrado.</p>
            @endforelse
        </div>
    </div>
@endsection
