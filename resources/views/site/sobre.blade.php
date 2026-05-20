@extends('layouts.app')

@section('title', 'Sobre Nós - DuoStride Robotics')

@section('content')
    <section class="hero">
        <div class="container">
            <h1>Sobre DuoStride Robotics</h1>
            <p>Liderança em Inovação Robótica</p>
        </div>
    </section>

    <section class="container">
        <h2>Nossa História</h2>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; align-items: center; margin: 2rem 0;">
            <div>
                <p style="font-size: 1.1rem; margin-bottom: 1rem;">
                    A ideia da DuoStride surgiu através de duas amigas que estudam e trabalham juntas na área da tecnologia. Observando o crescimento da automação e da inteligência artificial, decidiram criar robôs humanizados capazes de aproximar humanos e tecnologia de forma acessível, inovadora e eficiente.
                </p>
                <p style="font-size: 1.1rem; margin-bottom: 1rem;">
                    Com uma equipe multidisciplinar de engenheiros, pesquisadores e designers, desenvolvemos soluções robóticas de vanguarda que combinam inteligência artificial com engenharia de precisão.
                </p>
                <p style="font-size: 1.1rem; margin-bottom: 1rem;">
                    Ao longo de mais de 15 anos, expandimos nossa presença globalmente, entregando soluções customizadas em mais de 50 países.
                </p>
            </div>
            <div style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); padding: 2rem; border-radius: 8px; color: white; text-align: center;">
                <h3 style="color: var(--secondary-color); font-size: 2rem; margin-bottom: 1rem;">Desde 2011</h3>
                <p style="font-size: 1.5rem; margin-bottom: 0.5rem;">Inovando em Robótica Humanoides</p>
                <p style="opacity: 0.9;">15+ anos de excelência e dedicação</p>
            </div>
        </div>
    </section>

    <section style="background: var(--light-bg); padding: 3rem 0; margin: 2rem 0;">
        <div class="container">
            <h2>Nossa Missão, Visão e Valores</h2>
            <div class="cards-grid" style="margin-top: 2rem;">
                <div class="card">
                    <h3>🎯 Missão</h3>
                    <p>Desenvolver e fornecer robôs humanoides de qualidade excepcional que transformem indústrias e melhorem a vida das pessoas, através de inovação constante e excelência tecnológica.</p>
                </div>
                <div class="card">
                    <h3>🔭 Visão</h3>
                    <p>Ser a empresa líder global em soluções de robótica humanoides, reconhecida pela inovação, qualidade e comprometimento com o futuro sustentável.</p>
                </div>
                <div class="card">
                    <h3>💎 Valores</h3>
                    <ul style="list-style: none; text-align: left;">
                        <li>✓ Inovação contínua</li>
                        <li>✓ Excelência técnica</li>
                        <li>✓ Integridade e confiança</li>
                        <li>✓ Sustentabilidade</li>
                        <li>✓ Colaboração global</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="container">
        <h2>Nossa Equipe de Especialistas</h2>
        <p style="text-align: center; font-size: 1.1rem; margin-bottom: 2rem; color: #666;">
            Composta por profissionais altamente qualificados e apaixonados por tecnologia
        </p>
        <div class="cards-grid">
            <div class="card" style="text-align: center;">
                <h3>Pesquisa & Desenvolvimento</h3>
                <p>Mais de 200 engenheiros e pesquisadores dedicados a criar a próxima geração de robôs.</p>
            </div>
            <div class="card" style="text-align: center;">
                <h3>Manufatura</h3>
                <p>Fábricas de última geração com controle de qualidade rigoroso em 5 continentes.</p>
            </div>
            <div class="card" style="text-align: center;">
                <h3>Suporte & Serviços</h3>
                <p>Equipe global disponível 24/7 para garantir o máximo de operabilidade.</p>
            </div>
            <div class="card" style="text-align: center;">
                <h3>Vendas & Parcerias</h3>
                <p>Representantes estratégicos em principais mercados mundiais.</p>
            </div>
            <div class="card" style="text-align: center;">
                <h3>Inovação & IA</h3>
                <p>Especialistas em inteligência artificial e aprendizado de máquina.</p>
            </div>
            <div class="card" style="text-align: center;">
                <h3>Qualidade & Conformidade</h3>
                <p>Garantindo padrões internacionais e certificações de segurança.</p>
            </div>
        </div>
    </section>

    <section style="background: var(--light-bg); padding: 3rem 0; margin: 2rem 0;">
        <div class="container">
            <h2>Diferenciais DuoStride</h2>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin: 2rem 0;">
                <div>
                    <h3 style="color: var(--primary-color); margin-bottom: 1rem;">✨ Tecnologia Patenteada</h3>
                    <p style="margin-bottom: 2rem;">50+ patentes registradas em tecnologia robótica humanoides, garantindo a excelência e inovação de nossos produtos.</p>

                    <h3 style="color: var(--primary-color); margin-bottom: 1rem;">🎓 Educação e Treinamento</h3>
                    <p style="margin-bottom: 2rem;">Programa completo de treinamento e certificação para clientes, garantindo máximo aproveitamento dos robôs.</p>

                    <h3 style="color: var(--primary-color); margin-bottom: 1rem;">🔐 Segurança em Primeiro Lugar</h3>
                    <p>Robôs desenvolvidos com os mais rigorosos padrões de segurança internacionais (ISO 13849, ISO 10218).</p>
                </div>
                <div>
                    <h3 style="color: var(--primary-color); margin-bottom: 1rem;">🌱 Sustentabilidade</h3>
                    <p style="margin-bottom: 2rem;">Robôs eficientes em energia, com componentes recicláveis e compromisso com neutralidade de carbono até 2030.</p>

                    <h3 style="color: var(--primary-color); margin-bottom: 1rem;">🤝 Parcerias Estratégicas</h3>
                    <p style="margin-bottom: 2rem;">Colaborações com as maiores universidades e institutos de pesquisa do mundo.</p>

                    <h3 style="color: var(--primary-color); margin-bottom: 1rem;">📊 Customização Total</h3>
                    <p>Soluções totalmente personalizáveis para atender às necessidades específicas de cada cliente.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="container">
        <h2>Prêmios e Reconhecimentos</h2>
        <div class="cards-grid" style="margin: 2rem 0;">
            <div class="card" style="text-align: center; border-top: 4px solid var(--secondary-color);">
                <p style="font-size: 2rem; margin-bottom: 0.5rem;">🏆</p>
                <h3>Best Innovation Award 2023</h3>
                <p>International Robotics Federation</p>
            </div>
            <div class="card" style="text-align: center; border-top: 4px solid var(--secondary-color);">
                <p style="font-size: 2rem; margin-bottom: 0.5rem;">⭐</p>
                <h3>Sustainable Technology Award</h3>
                <p>Global Green Initiative</p>
            </div>
            <div class="card" style="text-align: center; border-top: 4px solid var(--secondary-color);">
                <p style="font-size: 2rem; margin-bottom: 0.5rem;">🌟</p>
                <h3>Best Employer Award</h3>
                <p>Tech Leadership Magazine</p>
            </div>
            <div class="card" style="text-align: center; border-top: 4px solid var(--secondary-color);">
                <p style="font-size: 2rem; margin-bottom: 0.5rem;">🎖️</p>
                <h3>Excellence in Service</h3>
                <p>Customer Satisfaction Index</p>
            </div>
        </div>
    </section>

    <section style="background: linear-gradient(135deg, var(--primary-color) 0%, #1a2f5a 100%); color: white; padding: 3rem 0;">
        <div class="container">
            <h2 style="color: white;">Deseja Conhecer Mais?</h2>
            <p style="text-align: center; font-size: 1.1rem; margin-bottom: 2rem; opacity: 0.95;">
                Converse com nossos especialistas e descubra como podemos transformar sua empresa.
            </p>
            <div style="text-align: center;">
                <a href="{{ route('contato') }}" class="btn btn-primary">Entrar em Contato</a>
            </div>
        </div>
    </section>
@endsection
