<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Agendamento</title>
    @vite('resources/css/app.css', 'resources/js/app.js')
</head>
<body>
    <nav class="navbar">
        <div class="navbar-content">
            <div class="navbar-title">Barbearia</div>
            <div class="navbar-links">
                <a href="{{ route('agendamento.create') }}">Agendar</a>
                <a href="{{ route('admin.dashboard') }}">Admin</a>
            </div>
        </div>
    </nav>

    <main class="container" style="padding: 1rem 1rem; margin: 0 auto;">
        @yield('content')
    </main>

    <footer style="text-align: center; padding: 2rem 1rem; margin-top: 3rem; background-color: #f5f5f5; color: #666; font-size: 0.9rem; border-top: 1px solid #ddd;">
        <p>&copy; 2026 Barbearia. Todos os direitos reservados.</p>
    </footer>
</body>
</html>
