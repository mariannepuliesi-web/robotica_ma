@extends('layouts.app')

@section('title', 'Produtos - DuoStride Robotics')

@section('content')
    <section class="hero">
        <div class="container">
            <h1>Nossos Produtos</h1>
            <p>Robôs Humanoides de Alta Tecnologia</p>
        </div>
    </section>

    <section class="container">
        <h2>Linha de Robôs Humanoides</h2>
        <p style="text-align: center; font-size: 1.1rem; margin-bottom: 3rem; color: #666;">
            Conheça nossa completa linha de robôs, cada um projetado para atender necessidades específicas de diferentes setores.
        </p>

        <div class="cards-grid" style="margin-bottom: 3rem;">
            <!-- Produto 1 -->
            <div class="product-card">
                <div class="product-image">DS-1000</div>
                <div class="product-info">
                    <h3>DS-1000 • Série Industrial</h3>
                    <div class="product-price">R$ 250.000,00</div>
                    <p class="product-description">Robô industrial de alta performance, ideal para linhas de produção e manufatura avançada.</p>
                    <ul class="product-features">
                        <li>Capacidade de carga: 50kg</li>
                        <li>Precisão: ±0.5mm</li>
                        <li>Velocidade de operação: 2m/s</li>
                        <li>Autonomia: até 12 horas</li>
                        <li>IA Avançada integrada</li>
                        <li>Certificação ISO 13849-1</li>
                    </ul>
                    <a href="{{ route('contato') }}" class="btn btn-secondary" style="width: 100%;">Solicitar Info</a>
                </div>
            </div>

            <!-- Produto 2 -->
            <div class="product-card">
                <div class="product-image">DS-2000</div>
                <div class="product-info">
                    <h3>DS-2000 • Série Serviços</h3>
                    <div class="product-price">R$ 180.000,00</div>
                    <p class="product-description">Robô versátil para serviços gerais, limpeza, logística e atendimento ao cliente.</p>
                    <ul class="product-features">
                        <li>Interação natural com humanos</li>
                        <li>Capacidade de carga: 30kg</li>
                        <li>Mobilidade em ambientes complexos</li>
                        <li>Reconhecimento facial avançado</li>
                        <li>Múltiplos idiomas suportados</li>
                        <li>Bateria de 15 horas</li>
                    </ul>
                    <a href="{{ route('contato') }}" class="btn btn-secondary" style="width: 100%;">Solicitar Info</a>
                </div>
            </div>

            <!-- Produto 3 -->
            <div class="product-card">
                <div class="product-image">DS-3000</div>
                <div class="product-info">
                    <h3>DS-3000 • Série Médica</h3>
                    <div class="product-price">R$ 350.000,00</div>
                    <p class="product-description">Robô especializado em ambientes hospitalares com funcionalidades cirúrgicas avançadas.</p>
                    <ul class="product-features">
                        <li>Precisão cirúrgica: ±0.1mm</li>
                        <li>Esterilização completa</li>
                        <li>Sistema sensorial tátil</li>
                        <li>Câmeras 4K integradas</li>
                        <li>Certificação médica internacional</li>
                        <li>Compatibilidade c/ equipamentos</li>
                    </ul>
                    <a href="{{ route('contato') }}" class="btn btn-secondary" style="width: 100%;">Solicitar Info</a>
                </div>
            </div>

            <!-- Produto 4 -->
            <div class="product-card">
                <div class="product-image">DS-4000</div>
                <div class="product-info">
                    <h3>DS-4000 • Série Compacta</h3>
                    <div class="product-price">R$ 120.000,00</div>
                    <p class="product-description">Robô compacto e portátil, perfeito para pequenos negócios e ambientes limitados.</p>
                    <ul class="product-features">
                        <li>Peso: apenas 45kg</li>
                        <li>Altura ajustável (1.2m a 1.8m)</li>
                        <li>Mobilidade 360°</li>
                        <li>Interface touch screen</li>
                        <li>Instalação rápida</li>
                        <li>Custo operacional reduzido</li>
                    </ul>
                    <a href="{{ route('contato') }}" class="btn btn-secondary" style="width: 100%;">Solicitar Info</a>
                </div>
            </div>

            <!-- Produto 5 -->
            <div class="product-card">
                <div class="product-image">DS-5000</div>
                <div class="product-info">
                    <h3>DS-5000 • Série Premium</h3>
                    <div class="product-price">R$ 500.000,00</div>
                    <p class="product-description">Flagship DuoStride - Robô humanoides com o máximo de capacidades e personalizações.</p>
                    <ul class="product-features">
                        <li>Capacidade de carga: 100kg</li>
                        <li>Múltiplas funções em um único robô</li>
                        <li>Aprendizado profundo integrado</li>
                        <li>Suporte a 50+ idiomas</li>
                        <li>Customização total</li>
                        <li>Suporte premium 24/7</li>
                    </ul>
                    <a href="{{ route('contato') }}" class="btn btn-secondary" style="width: 100%;">Solicitar Info</a>
                </div>
            </div>

            <!-- Produto 6 -->
            <div class="product-card">
                <div class="product-image">DS-6000</div>
                <div class="product-info">
                    <h3>DS-6000 • Série Pesquisa</h3>
                    <div class="product-price">Sistema Customizado</div>
                    <p class="product-description">Plataforma de pesquisa totalmente aberta e personalizável para instituições acadêmicas.</p>
                    <ul class="product-features">
                        <li>API completa aberta</li>
                        <li>Suporte para sensores custom</li>
                        <li>ROS 2 integration</li>
                        <li>Simulação avançada</li>
                        <li>Comunidade de pesquisadores</li>
                        <li>Preços acadêmicos especiais</li>
                    </ul>
                    <a href="{{ route('contato') }}" class="btn btn-secondary" style="width: 100%;">Solicitar Info</a>
                </div>
            </div>
        </div>
    </section>

    <section style="background: var(--light-bg); padding: 3rem 0; margin: 2rem 0;">
        <div class="container">
            <h2>Serviços e Suporte</h2>
            <div class="cards-grid">
                <div class="card">
                    <h3>📦 Instalação</h3>
                    <p>Instalação completa e on-site, com configuração inicial e testes de funcionalidade por nossa equipe especializada.</p>
                </div>
                <div class="card">
                    <h3>🎓 Treinamento</h3>
                    <p>Programas de treinamento personalizados para sua equipe, com certificação e documentação completa.</p>
                </div>
                <div class="card">
                    <h3>🛠️ Manutenção</h3>
                    <p>Serviços de manutenção preventiva e corretiva, com peças de reposição garantidas.</p>
                </div>
                <div class="card">
                    <h3>⚙️ Customização</h3>
                    <p>Modificações e personalizações conforme suas necessidades específicas e workflows únicos.</p>
                </div>
                <div class="card">
                    <h3>🔄 Atualizações</h3>
                    <p>Updates regulares de software e firmware para novas features e melhorias de segurança.</p>
                </div>
                <div class="card">
                    <h3>💻 Suporte Técnico</h3>
                    <p>Suporte técnico 24/7 por chat, telefone ou video conferência com nossos especialistas.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="container">
        <h2>Comparativo de Produtos</h2>
        <div style="overflow-x: auto; margin: 2rem 0;">
            <table style="width: 100%; border-collapse: collapse; background: white; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                <thead>
                    <tr style="background: var(--primary-color); color: white;">
                        <th style="padding: 1rem; text-align: left;">Modelo</th>
                        <th style="padding: 1rem; text-align: center;">Carga</th>
                        <th style="padding: 1rem; text-align: center;">Precisão</th>
                        <th style="padding: 1rem; text-align: center;">IA</th>
                        <th style="padding: 1rem; text-align: center;">Autonomia</th>
                        <th style="padding: 1rem; text-align: center;">Preço</th>
                    </tr>
                </thead>
                <tbody>
                    <tr style="border-bottom: 1px solid var(--border-color);">
                        <td style="padding: 1rem;">DS-1000</td>
                        <td style="padding: 1rem; text-align: center;">50kg</td>
                        <td style="padding: 1rem; text-align: center;">±0.5mm</td>
                        <td style="padding: 1rem; text-align: center;">✓ Avançada</td>
                        <td style="padding: 1rem; text-align: center;">12h</td>
                        <td style="padding: 1rem; text-align: center;">R$ 250k</td>
                    </tr>
                    <tr style="border-bottom: 1px solid var(--border-color); background: #f9f9f9;">
                        <td style="padding: 1rem;">DS-2000</td>
                        <td style="padding: 1rem; text-align: center;">30kg</td>
                        <td style="padding: 1rem; text-align: center;">±1mm</td>
                        <td style="padding: 1rem; text-align: center;">✓ Padrão</td>
                        <td style="padding: 1rem; text-align: center;">15h</td>
                        <td style="padding: 1rem; text-align: center;">R$ 180k</td>
                    </tr>
                    <tr style="border-bottom: 1px solid var(--border-color);">
                        <td style="padding: 1rem;">DS-3000</td>
                        <td style="padding: 1rem; text-align: center;">20kg</td>
                        <td style="padding: 1rem; text-align: center;">±0.1mm</td>
                        <td style="padding: 1rem; text-align: center;">✓ Ultra</td>
                        <td style="padding: 1rem; text-align: center;">10h</td>
                        <td style="padding: 1rem; text-align: center;">R$ 350k</td>
                    </tr>
                    <tr style="border-bottom: 1px solid var(--border-color); background: #f9f9f9;">
                        <td style="padding: 1rem;">DS-4000</td>
                        <td style="padding: 1rem; text-align: center;">15kg</td>
                        <td style="padding: 1rem; text-align: center;">±2mm</td>
                        <td style="padding: 1rem; text-align: center;">✓ Básica</td>
                        <td style="padding: 1rem; text-align: center;">18h</td>
                        <td style="padding: 1rem; text-align: center;">R$ 120k</td>
                    </tr>
                    <tr style="border-bottom: 1px solid var(--border-color);">
                        <td style="padding: 1rem;">DS-5000</td>
                        <td style="padding: 1rem; text-align: center;">100kg</td>
                        <td style="padding: 1rem; text-align: center;">±0.3mm</td>
                        <td style="padding: 1rem; text-align: center;">✓ Premium</td>
                        <td style="padding: 1rem; text-align: center;">20h</td>
                        <td style="padding: 1rem; text-align: center;">R$ 500k</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <section style="background: var(--light-bg); padding: 3rem 0; margin: 2rem 0;">
        <div class="container">
            <div style="text-align: center;">
                <h2>Não Sabe Qual Produto Escolher?</h2>
                <p style="font-size: 1.1rem; margin-bottom: 2rem; color: #666;">
                    Nossos consultores especializados podem ajudar você a encontrar a solução perfeita para suas necessidades.
                </p>
                <a href="{{ route('contato') }}" class="btn btn-primary">Fale com um Especialista</a>
            </div>
        </div>
    </section>
@endsection
