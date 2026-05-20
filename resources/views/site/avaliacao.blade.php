@extends('layouts.app')

@section('title', 'Avaliações - DuoStride Robotics')

@section('content')
    <section class="hero">
        <div class="container">
            <h1>Avaliações de Clientes</h1>
            <p>O que nossos clientes dizem sobre nós</p>
        </div>
    </section>

    <section class="container">
        <h2>Classificação Geral</h2>
        <div style="display: grid; grid-template-columns: auto 1fr; gap: 3rem; align-items: center; margin: 2rem 0; background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <div style="text-align: center;">
                <div style="font-size: 4rem; color: var(--accent-color); margin-bottom: 0.5rem;">4.9</div>
                <div class="rating" style="font-size: 2rem;">⭐⭐⭐⭐⭐</div>
                <p style="color: #666; margin-top: 0.5rem;">Baseado em 287 avaliações</p>
            </div>
            <div>
                <div style="margin-bottom: 1rem;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                        <span>⭐⭐⭐⭐⭐ Excelente</span>
                        <span style="color: #666;">82%</span>
                    </div>
                    <div style="background: #e0e0e0; height: 8px; border-radius: 4px; overflow: hidden;">
                        <div style="background: var(--secondary-color); height: 100%; width: 82%;"></div>
                    </div>
                </div>
                <div style="margin-bottom: 1rem;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                        <span>⭐⭐⭐⭐ Muito Bom</span>
                        <span style="color: #666;">15%</span>
                    </div>
                    <div style="background: #e0e0e0; height: 8px; border-radius: 4px; overflow: hidden;">
                        <div style="background: #ffc107; height: 100%; width: 15%;"></div>
                    </div>
                </div>
                <div style="margin-bottom: 1rem;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                        <span>⭐⭐⭐ Bom</span>
                        <span style="color: #666;">2%</span>
                    </div>
                    <div style="background: #e0e0e0; height: 8px; border-radius: 4px; overflow: hidden;">
                        <div style="background: #4caf50; height: 100%; width: 2%;"></div>
                    </div>
                </div>
                <div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                        <span>⭐ Necessita Melhoria</span>
                        <span style="color: #666;">1%</span>
                    </div>
                    <div style="background: #e0e0e0; height: 8px; border-radius: 4px; overflow: hidden;">
                        <div style="background: #f44336; height: 100%; width: 1%;"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section style="background: var(--light-bg); padding: 3rem 0; margin: 2rem 0;">
        <div class="container">
            <h2>Depoimentos de Clientes</h2>
            <div style="margin: 2rem 0;">
                <!-- Avaliação 1 -->
                <div class="review-card">
                    <div class="reviewer-info">
                        <div>
                            <div class="reviewer-name">Carlos Silva</div>
                            <p style="font-size: 0.9rem; color: #666; margin-top: 0.3rem;">CEO - TechManufacturing Ltd.</p>
                        </div>
                        <div>
                            <div class="rating">⭐⭐⭐⭐⭐</div>
                            <div class="review-date">Verificado em 15/04/2026</div>
                        </div>
                    </div>
                    <p style="margin-bottom: 1rem; line-height: 1.8;">
                        "Os robôs DuoStride transformaram completamente nossa linha de produção. A precisão e a confiabilidade são incomparáveis. Em apenas 6 meses, recuperamos nosso investimento através do aumento de produtividade. Recomendo fortemente para qualquer empresa que queira otimizar seus processos."
                    </p>
                    <div style="background: #f5f5f5; padding: 1rem; border-radius: 5px; font-size: 0.9rem; color: #666;">
                        <strong>Setor:</strong> Manufatura • <strong>Modelo:</strong> DS-1000 (5 unidades)
                    </div>
                </div>

                <!-- Avaliação 2 -->
                <div class="review-card">
                    <div class="reviewer-info">
                        <div>
                            <div class="reviewer-name">Dra. Mariana Santos</div>
                            <p style="font-size: 0.9rem; color: #666; margin-top: 0.3rem;">Diretora Médica - Hospital Central</p>
                        </div>
                        <div>
                            <div class="rating">⭐⭐⭐⭐⭐</div>
                            <div class="review-date">Verificado em 22/03/2026</div>
                        </div>
                    </div>
                    <p style="margin-bottom: 1rem; line-height: 1.8;">
                        "O DS-3000 revolucionou nosso departamento cirúrgico. A precisão e a segurança oferecidas são excepcionais. Nossos pacientes têm recuperação mais rápida e com menos complicações. O suporte técnico da DuoStride é excepcional e sempre disponível."
                    </p>
                    <div style="background: #f5f5f5; padding: 1rem; border-radius: 5px; font-size: 0.9rem; color: #666;">
                        <strong>Setor:</strong> Saúde • <strong>Modelo:</strong> DS-3000 (2 unidades)
                    </div>
                </div>

                <!-- Avaliação 3 -->
                <div class="review-card">
                    <div class="reviewer-info">
                        <div>
                            <div class="reviewer-name">João Oliveira</div>
                            <p style="font-size: 0.9rem; color: #666; margin-top: 0.3rem;">Gerente de Operações - LogisticHub</p>
                        </div>
                        <div>
                            <div class="rating">⭐⭐⭐⭐⭐</div>
                            <div class="review-date">Verificado em 08/02/2026</div>
                        </div>
                    </div>
                    <p style="margin-bottom: 1rem; line-height: 1.8;">
                        "A integração com nosso sistema de WMS foi perfeita. Os robôs DS-2000 aumentaram nossa velocidade de processamento em 60% e reduziram erros drasticamente. Estamos muito impressionados com a qualidade e o suporte pós-venda."
                    </p>
                    <div style="background: #f5f5f5; padding: 1rem; border-radius: 5px; font-size: 0.9rem; color: #666;">
                        <strong>Setor:</strong> Logística • <strong>Modelo:</strong> DS-2000 (10 unidades)
                    </div>
                </div>

                <!-- Avaliação 4 -->
                <div class="review-card">
                    <div class="reviewer-info">
                        <div>
                            <div class="reviewer-name">Ana Costa</div>
                            <p style="font-size: 0.9rem; color: #666; margin-top: 0.3rem;">Diretora - Hotel Plaza</p>
                        </div>
                        <div>
                            <div class="rating">⭐⭐⭐⭐⭐</div>
                            <div class="review-date">Verificado em 30/01/2026</div>
                        </div>
                    </div>
                    <p style="margin-bottom: 1rem; line-height: 1.8;">
                        "Nossos hóspedes adoram o robô recepcionista DS-2000. Ele oferece informações incríveis sobre a cidade e os hóspedes comentam que é uma experiência futurista única. Aumento de satisfação em 45% desde sua implementação!"
                    </p>
                    <div style="background: #f5f5f5; padding: 1rem; border-radius: 5px; font-size: 0.9rem; color: #666;">
                        <strong>Setor:</strong> Hotelaria • <strong>Modelo:</strong> DS-2000 (1 unidade customizada)
                    </div>
                </div>

                <!-- Avaliação 5 -->
                <div class="review-card">
                    <div class="reviewer-info">
                        <div>
                            <div class="reviewer-name">Prof. Roberto Mendes</div>
                            <p style="font-size: 0.9rem; color: #666; margin-top: 0.3rem;">Diretor - Instituto Politécnico</p>
                        </div>
                        <div>
                            <div class="rating">⭐⭐⭐⭐</div>
                            <div class="review-date">Verificado em 14/01/2026</div>
                        </div>
                    </div>
                    <p style="margin-bottom: 1rem; line-height: 1.8;">
                        "Excelente plataforma de pesquisa! O DS-6000 permite customizações incríveis para nossos projetos acadêmicos. A API é bem documentada e o suporte aos pesquisadores é fantástico. Os preços para instituição acadêmica são muito justos."
                    </p>
                    <div style="background: #f5f5f5; padding: 1rem; border-radius: 5px; font-size: 0.9rem; color: #666;">
                        <strong>Setor:</strong> Pesquisa • <strong>Modelo:</strong> DS-6000 (3 unidades para labs)
                    </div>
                </div>

                <!-- Avaliação 6 -->
                <div class="review-card">
                    <div class="reviewer-info">
                        <div>
                            <div class="reviewer-name">Felipe Gomes</div>
                            <p style="font-size: 0.9rem; color: #666; margin-top: 0.3rem;">Proprietário - Eletro Shop</p>
                        </div>
                        <div>
                            <div class="rating">⭐⭐⭐⭐⭐</div>
                            <div class="review-date">Verificado em 28/12/2025</div>
                        </div>
                    </div>
                    <p style="margin-bottom: 1rem; line-height: 1.8;">
                        "Como pequeno comerciante, o DS-4000 foi perfeito! Fácil de instalar, não ocupava muito espaço, e o custo operacional é bem razoável. Minha loja agora tem ar futurista e os clientes estão fascinados. Muito recomendado!"
                    </p>
                    <div style="background: #f5f5f5; padding: 1rem; border-radius: 5px; font-size: 0.9rem; color: #666;">
                        <strong>Setor:</strong> Varejo • <strong>Modelo:</strong> DS-4000 (1 unidade)
                    </div>
                </div>

                <!-- Avaliação 7 -->
                <div class="review-card">
                    <div class="reviewer-info">
                        <div>
                            <div class="reviewer-name">Lucia Martinez</div>
                            <p style="font-size: 0.9rem; color: #666; margin-top: 0.3rem;">Gerente de Recursos - GlobalTech</p>
                        </div>
                        <div>
                            <div class="rating">⭐⭐⭐⭐</div>
                            <div class="review-date">Verificado em 10/12/2025</div>
                        </div>
                    </div>
                    <p style="margin-bottom: 1rem; line-height: 1.8;">
                        "Implementamos 15 robôs DS-1000 em nossa fábrica. Ficamos muito satisfeitos com o aumento de produtividade (58%) e redução de acidentes. O treinamento fornecido foi completo e os técnicos foram muito profissionais. Planejamos expandir a frota."
                    </p>
                    <div style="background: #f5f5f5; padding: 1rem; border-radius: 5px; font-size: 0.9rem; color: #666;">
                        <strong>Setor:</strong> Indústria Pesada • <strong>Modelo:</strong> DS-1000 (15 unidades)
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container">
        <h2>Certificações e Reconhecimentos</h2>
        <div class="cards-grid" style="margin: 2rem 0;">
            <div class="card" style="text-align: center;">
                <p style="font-size: 3rem; margin-bottom: 1rem;">✓</p>
                <h3>ISO 9001:2015</h3>
                <p style="font-size: 0.9rem; color: #666;">Gerenciamento de Qualidade</p>
            </div>
            <div class="card" style="text-align: center;">
                <p style="font-size: 3rem; margin-bottom: 1rem;">✓</p>
                <h3>ISO 13849-1</h3>
                <p style="font-size: 0.9rem; color: #666;">Segurança Robótica</p>
            </div>
            <div class="card" style="text-align: center;">
                <p style="font-size: 3rem; margin-bottom: 1rem;">✓</p>
                <h3>ISO 10218-1</h3>
                <p style="font-size: 0.9rem; color: #666;">Robôs Industriais</p>
            </div>
            <div class="card" style="text-align: center;">
                <p style="font-size: 3rem; margin-bottom: 1rem;">✓</p>
                <h3>CE Marking</h3>
                <p style="font-size: 0.9rem; color: #666;">Conformidade Europa</p>
            </div>
            <div class="card" style="text-align: center;">
                <p style="font-size: 3rem; margin-bottom: 1rem;">✓</p>
                <h3>ISO 14001</h3>
                <p style="font-size: 0.9rem; color: #666;">Gestão Ambiental</p>
            </div>
            <div class="card" style="text-align: center;">
                <p style="font-size: 3rem; margin-bottom: 1rem;">✓</p>
                <h3>SOC 2 Type II</h3>
                <p style="font-size: 0.9rem; color: #666;">Segurança de Dados</p>
            </div>
        </div>
    </section>

    <section style="background: var(--light-bg); padding: 3rem 0; margin: 2rem 0;">
        <div class="container">
            <h2>Compartilhe Sua Experiência</h2>
            <p style="text-align: center; font-size: 1.1rem; margin-bottom: 2rem; color: #666;">
                Você é cliente DuoStride? Deixe sua avaliação e ajude outros a conhecer nossos produtos!
            </p>
            <div style="text-align: center;">
                <a href="{{ route('contato') }}" class="btn btn-primary">Deixar Avaliação</a>
            </div>
        </div>
    </section>

    <section class="container">
        <h2>Por que Escolher DuoStride?</h2>
        <div class="cards-grid" style="margin: 2rem 0;">
            <div class="card">
                <h3>🎯 Qualidade Comprovada</h3>
                <p>287 avaliações com média de 4.9 estrelas demonstram nossa excelência consistente.</p>
            </div>
            <div class="card">
                <h3>👥 Clientes Satisfeitos</h3>
                <p>98% dos clientes recomendariam DuoStride para colegas e parceiros de negócio.</p>
            </div>
            <div class="card">
                <h3>💼 Casos de Sucesso</h3>
                <p>Implementações bem-sucedidas em diversos setores com ROI comprovado.</p>
            </div>
            <div class="card">
                <h3>🏆 Prêmios Internacionais</h3>
                <p>Reconhecimento global por inovação, qualidade e atendimento ao cliente.</p>
            </div>
        </div>
    </section>
@endsection
