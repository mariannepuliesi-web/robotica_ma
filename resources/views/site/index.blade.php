@extends('layouts.app')

@section('title', 'Home - DuoStride Robotics')

@section('content')
    <section class="hero">
        <div class="container">
            <h1>🚀 Bem-vindo à DuoStride Robotics</h1>
            <p>Inovação em Robótica Humanoides - Transformando o Futuro</p>
            <div class="hero-buttons">
                <a href="{{ route('produtos') }}" class="btn btn-primary">Ver Produtos</a>
                <a href="{{ route('contato') }}" class="btn btn-secondary">Entrar em Contato</a>
            </div>
            <video class="hero-video" controls autoplay muted loop playsinline>
                <source src="{{ asset('images/video.mp4') }}" type="video/mp4">
            
            </video>
        </div>
    </section>

    <section class="container">
        <h2>Por que Escolher DuoStride?</h2>
        <div class="cards-grid">
            <div class="card">
                <h3>🎯 Tecnologia Avançada</h3>
                <p>Robôs com inteligência artificial de ponta, capazes de realizar tarefas complexas com precisão e eficiência.</p>
            </div>
            <div class="card">
                <h3>🔧 Fácil Integração</h3>
                <p>Soluções que se integram perfeitamente com seus sistemas existentes, sem complicações.</p>
            </div>
            <div class="card">
                <h3>💰 Retorno de Investimento</h3>
                <p>Redução significativa de custos operacionais e aumento de produtividade em pouco tempo.</p>
            </div>
            <div class="card">
                <h3>👥 Suporte 24/7</h3>
                <p>Equipe técnica dedicada pronta para ajudar quando você precisar, em qualquer hora.</p>
            </div>
            <div class="card">
                <h3>🌍 Presença Global</h3>
                <p>Atuamos em diversos países, entregando soluções robóticas personalizadas para cada mercado.</p>
            </div>
            <div class="card">
                <h3>♻️ Sustentável</h3>
                <p>Comprometidos com práticas ecológicas e responsabilidade ambiental em todas as nossas operações.</p>
            </div>
        </div>
    </section>

    <section style="background: linear-gradient(135deg, #f0f4f8 0%, #e8eef7 100%); padding: 3rem 0; margin: 2rem 0;">
        <div class="container">
            <h2>Nossos Números</h2>
            <div class="cards-grid">
                <div class="card" style="text-align: center; border-left: none;">
                    <h3 style="font-size: 2.5rem; color: #ff6b35;">500+</h3>
                    <p>Robôs Vendidos</p>
                </div>
                <div class="card" style="text-align: center; border-left: none;">
                    <h3 style="font-size: 2.5rem; color: #ff6b35;">50+</h3>
                    <p>Países Atendidos</p>
                </div>
                <div class="card" style="text-align: center; border-left: none;">
                    <h3 style="font-size: 2.5rem; color: #ff6b35;">1000+</h3>
                    <p>Clientes Satisfeitos</p>
                </div>
                <div class="card" style="text-align: center; border-left: none;">
                    <h3 style="font-size: 2.5rem; color: #ff6b35;">15+</h3>
                    <p>Anos de Experiência</p>
                </div>
            </div>
        </div>
    </section>

    <section class="container">
        <h2>Aplicações em Diferentes Setores</h2>
        <div class="cards-grid">
            <div class="card">
                <h3>🏭 Manufatura</h3>
                <p>Automação de linhas de produção com precisão e eficiência incomparáveis.</p>
            </div>
            <div class="card">
                <h3>🏥 Saúde</h3>
                <p>Assistência cirúrgica e atendimento ao paciente com segurança e conforto.</p>
            </div>
            <div class="card">
                <h3>🛍️ Logística</h3>
                <p>Classificação, empacotamento e distribuição de produtos em grandes volumes.</p>
            </div>
            <div class="card">
                <h3>🏢 Recepção</h3>
                <p>Robôs receptivos para boas-vindas e interação natural com pessoas.</p>
            </div>
            <div class="card">
                <h3>🔬 Pesquisa</h3>
                <p>Assistência em laboratórios e pesquisas científicas de qualquer complexidade.</p>
            </div>
            <div class="card">
                <h3>🏠 Doméstico</h3>
                <p>Assistentes pessoais para tarefas do dia a dia e companhia inteligente.</p>
            </div>
        </div>
    </section>

    <section style="background: linear-gradient(135deg, var(--primary-color) 0%, #1a2f5a 100%); color: white; padding: 3rem 0; margin: 2rem 0;">
        <div class="container">
            <div style="text-align: center;">
                <h2 style="color: white; margin-bottom: 1rem;">Pronto para Revolucionar seu Negócio?</h2>
                <p style="font-size: 1.2rem; margin-bottom: 2rem; opacity: 0.95;">Agende uma demonstração gratuita dos nossos robôs humanoides hoje mesmo!</p>
                <a href="{{ route('contato') }}" class="btn btn-primary">Solicitar Demonstração</a>
            </div>
        </div>
    </section>
@endsection
