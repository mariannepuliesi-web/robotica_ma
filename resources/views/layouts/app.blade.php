<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'DuoStride Robotics') - Robôs Humanoides</title>
    <link rel="stylesheet" href="{{ asset('css/duostride.css') }}">
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <a href="/" class="logo">
                    <img src="{{ asset('images/logo.png') }}" alt="DuoStride Logo" class="logo-image">
                    <span>DuoStride</span>
                </a>
                <nav>
                    <ul>
                        <li><a href="{{ route('home') }}" class="@if(Route::currentRouteName() === 'home') active @endif">Home</a></li>
                        <li><a href="{{ route('sobre') }}" class="@if(Route::currentRouteName() === 'sobre') active @endif">Sobre</a></li>
                        <li><a href="{{ route('produtos') }}" class="@if(Route::currentRouteName() === 'produtos') active @endif">Produtos</a></li>
                        <li><a href="{{ route('contato') }}" class="@if(Route::currentRouteName() === 'contato') active @endif">Contato</a></li>
                        <li><a href="{{ route('avaliacao') }}" class="@if(Route::currentRouteName() === 'avaliacao') active @endif">Avaliações</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h4>Sobre DuoStride</h4>
                    <p>Líder em tecnologia de robótica humanoides, oferecendo soluções inovadoras para diversos setores.</p>
                </div>
                <div class="footer-section">
                    <h4>Links Rápidos</h4>
                    <ul>
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('sobre') }}">Sobre Nós</a></li>
                        <li><a href="{{ route('produtos') }}">Produtos</a></li>
                        <li><a href="{{ route('contato') }}">Contato</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Contato</h4>
                    <ul>
                        <li>📧 contato@duostride.com.br</li>
                        <li>📱 +55 (11) 98765-4321</li>
                        <li>📍 São Paulo, Brazil</li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Redes Sociais</h4>
                    <ul>
                        <li><a href="#">Facebook</a></li>
                        <li><a href="#">Instagram</a></li>
                        <li><a href="#">LinkedIn</a></li>
                        <li><a href="#">Twitter</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 DuoStride Robotics. Todos os direitos reservados.</p>
            </div>
        </div>
    </footer>
</body>
</html>
