@extends('layout.app')
@section('title', 'Agendamento')
@section('content')
    <div class="card">
        <h1>📅 Agendar Serviço</h1>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                <strong>Erros encontrados:</strong>
                <ul style="margin-top: 0.5rem; margin-left: 1.25rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($barbeiros->isEmpty() || $servicos->isEmpty())
            <div class="alert alert-warning">
                <strong>⚠️ Atenção:</strong> Cadastre pelo menos 1 barbeiro e 1 serviço no painel administrativo.
                <div class="mt-2">
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary btn-small">Ir para painel admin →</a>
                </div>
            </div>
        @else
            <form action="{{ route('agendamentos.store') }}" method="post">
                @csrf
                <input type="hidden" id="old_date" value="{{ old('data_agendada') }}">
                <input type="hidden" id="old_time" value="{{ old('hora_agendada') }}">
                <input type="hidden" id="old_barber" value="{{ old('barbeiro_id') }}">

                <div class="form-group">
                    <label for="nome">Nome completo</label>
                    <input
                        type="text"
                        id="nome"
                        name="nome_completo"
                        autocomplete="name"
                        value="{{ old('nome_completo') }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        autocomplete="email"
                        value="{{ old('email') }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="telefone">Telefone</label>
                    <input
                        type="tel"
                        id="telefone"
                        name="telefone"
                        placeholder="(00) 00000-0000"
                        maxlength="15"
                        inputmode="tel"
                        value="{{ old('telefone') }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="servico">Tipo de serviço</label>
                    <select id="servico" name="servico_id" required>
                        <option value="">Selecione um serviço</option>
                        @foreach ($servicos as $service)
                            <option value="{{ $service->id }}" @selected((string) old('servico_id') === (string) $service->id)>
                                {{ $service->nome }} ({{ $service->duracao_minutos }} min)
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="data">Escolha o dia</label>
                    <select id="data" name="data_agendada" required>
                        <option value="">Selecione uma data</option>
                    </select>
                </div>

                <div id="agenda_por_barbeiro" class="card" style="background-color: #f9f9f9; margin: 1.5rem 0;">
                    <p style="color: #666;">📋 Escolha um dia para ver os horários disponíveis de cada barbeiro.</p>
                </div>

                <div class="form-group">
                    <label for="barbeiro">Barbeiro desejado</label>
                    <select id="barbeiro" name="barbeiro_id" required>
                        <option value="">Selecione um barbeiro</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="hora">Horários disponíveis</label>
                    <select id="hora" name="hora_agendada" required>
                        <option value="">Selecione um horário</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary btn-block">✓ Confirmar Agendamento</button>
            </form>
        @endif
    </div>

    <script>
        const telefoneInput = document.getElementById('telefone');

        telefoneInput?.addEventListener('input', function () {
            const numeros = this.value.replace(/\D/g, '').slice(0, 11);
            const parte1 = numeros.slice(0, 2);
            const parte2 = numeros.slice(2, 7);
            const parte3 = numeros.slice(7, 11);

            let valorFormatado = '';

            if (parte1) {
                valorFormatado += `(${parte1}`;
                if (parte1.length === 2) {
                    valorFormatado += ')';
                }
            }

            if (parte2) {
                valorFormatado += `${parte1.length === 2 ? ' ' : ''}${parte2}`;
            }

            if (parte3) {
                valorFormatado += `-${parte3}`;
            }

            this.value = valorFormatado;
        });

        const barberSelect = document.getElementById('barbeiro');
        const dateSelect = document.getElementById('data');
        const timeSelect = document.getElementById('hora');
        const agendaContainer = document.getElementById('agenda_por_barbeiro');
        const oldDate = document.getElementById('old_date')?.value || '';
        const oldTime = document.getElementById('old_time')?.value || '';
        const oldBarber = document.getElementById('old_barber')?.value || '';
        let scheduleByBarber = [];

        function setDefaultOption(select, text) {
            select.innerHTML = '';
            const option = document.createElement('option');
            option.value = '';
            option.textContent = text;
            select.appendChild(option);
        }

        function renderBarberSchedule(schedule) {
            agendaContainer.innerHTML = '';

            if (!schedule.length) {
                const noSlot = document.createElement('p');
                noSlot.textContent = '❌ Nenhum horário disponível neste dia.';
                noSlot.style.color = '#d32f2f';
                agendaContainer.appendChild(noSlot);
                return;
            }

            schedule.forEach((item) => {
                const section = document.createElement('div');
                section.className = 'list-item';
                section.style.backgroundColor = '#fafafa';

                const title = document.createElement('div');
                title.className = 'list-item-header';
                title.textContent = '💇 ' + item.barbeiro_nome;

                const times = document.createElement('div');
                times.className = 'list-item-text';
                times.textContent = '⏰ ' + item.horarios.map((time) => time.label).join(' · ');

                section.appendChild(title);
                section.appendChild(times);
                agendaContainer.appendChild(section);
            });
        }

        function populateBarberSelect(schedule, selectedBarber = '') {
            setDefaultOption(barberSelect, 'Selecione um barbeiro');

            schedule.forEach((item) => {
                const option = document.createElement('option');
                option.value = item.barbeiro_id;
                option.textContent = item.barbeiro_nome;
                if (selectedBarber && selectedBarber === String(item.barbeiro_id)) {
                    option.selected = true;
                }
                barberSelect.appendChild(option);
            });
        }

        async function loadDates(selectedDate = '') {
            setDefaultOption(dateSelect, 'Selecione uma data');
            setDefaultOption(timeSelect, 'Selecione um horário');
            setDefaultOption(barberSelect, 'Selecione um barbeiro');

            const response = await fetch('/agendamento/disponibilidade/datas');
            const dates = await response.json();

            dates.forEach((date) => {
                const option = document.createElement('option');
                option.value = date.value;
                option.textContent = date.label;
                if (selectedDate && selectedDate === date.value) {
                    option.selected = true;
                }
                dateSelect.appendChild(option);
            });

            if (selectedDate) {
                await loadScheduleByDate(selectedDate, oldBarber, oldTime);
            }
        }

        async function loadScheduleByDate(date, selectedBarber = '', selectedTime = '') {
            scheduleByBarber = [];
            setDefaultOption(timeSelect, 'Selecione um horário');
            setDefaultOption(barberSelect, 'Selecione um barbeiro');

            if (!date) {
                agendaContainer.innerHTML = '<p style="color: #666;">📋 Escolha um dia para ver os horários disponíveis de cada barbeiro.</p>';
                return;
            }

            const response = await fetch(`/agendamento/disponibilidade/agenda-dia?date=${date}`);
            scheduleByBarber = await response.json();

            renderBarberSchedule(scheduleByBarber);
            populateBarberSelect(scheduleByBarber, selectedBarber);

            if (selectedBarber) {
                loadTimesByBarber(selectedBarber, selectedTime);
            }
        }

        function loadTimesByBarber(barberId, selectedTime = '') {
            setDefaultOption(timeSelect, 'Selecione um horário');

            if (!barberId) {
                return;
            }

            const barberSchedule = scheduleByBarber.find((item) => String(item.barbeiro_id) === String(barberId));
            const times = barberSchedule?.horarios || [];

            times.forEach((time) => {
                const option = document.createElement('option');
                option.value = time.value;
                option.textContent = time.label;
                if (selectedTime && selectedTime === time.value) {
                    option.selected = true;
                }
                timeSelect.appendChild(option);
            });
        }

        barberSelect?.addEventListener('change', function () {
            loadTimesByBarber(this.value);
        });

        dateSelect?.addEventListener('change', async function () {
            await loadScheduleByDate(this.value);
        });

        loadDates(oldDate);
    </script>
@endsection

