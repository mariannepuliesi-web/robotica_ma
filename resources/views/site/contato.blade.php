@extends('layouts.app')

@section('title', 'Contato - DuoStride Robotics')

@section('content')
    <section class="hero">
        <div class="container">
            <h1>Entre em Contato</h1>
            <p>Estamos prontos para ajudar você</p>
        </div>
    </section>

    <section class="container">
        <h2>Fale Conosco</h2>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; margin: 2rem 0; align-items: start;">
            <div>
                <form style="background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                    <h3 style="color: var(--primary-color); margin-bottom: 1.5rem;">Envie sua Mensagem</h3>

                    <div class="form-group">
                        <label for="nome">Nome Completo *</label>
                        <input type="text" id="nome" name="nome" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required>
                    </div>

                    <div class="form-group">
                        <label for="empresa">Empresa</label>
                        <input type="text" id="empresa" name="empresa">
                    </div>

                    <div class="form-group">
                        <label for="telefone">Telefone</label>
                        <input type="tel" id="telefone" name="telefone">
                    </div>

                    <div class="form-group">
                        <label for="assunto">Assunto *</label>
                        <select id="assunto" name="assunto" required>
                            <option value="">Selecione um assunto</option>
                            <option value="demo">Solicitar Demonstração</option>
                            <option value="compra">Informações de Compra</option>
                            <option value="suporte">Suporte Técnico</option>
                            <option value="parceria">Parceria Comercial</option>
                            <option value="outro">Outro</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="mensagem">Mensagem *</label>
                        <textarea id="mensagem" name="mensagem" required></textarea>
                    </div>

                    <div class="form-group">
                        <label style="display: flex; align-items: center; font-weight: normal;">
                            <input type="checkbox" style="width: auto; margin-right: 0.5rem;" required>
                            Concordo com os termos de privacidade
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; cursor: pointer;">Enviar Mensagem</button>
                </form>
            </div>

            <div>
                <h3 style="color: var(--primary-color); margin-bottom: 2rem;">Informações de Contato</h3>

                <div style="background: linear-gradient(135deg, var(--primary-color), #1a2f5a); color: white; padding: 2rem; border-radius: 8px; margin-bottom: 2rem;">
                    <h4 style="margin-bottom: 0.5rem;">📍 Endereço</h4>
                    <p>Av. Tecnológica, 2000<br>São Paulo - SP 01310-100<br>Brasil</p>
                </div>

                <div style="background: linear-gradient(135deg, var(--primary-color), #1a2f5a); color: white; padding: 2rem; border-radius: 8px; margin-bottom: 2rem;">
                    <h4 style="margin-bottom: 0.5rem;">📞 Telefone</h4>
                    <p>+55 (11) 98765-4321<br><span style="opacity: 0.8;">Seg-Sex: 08h - 18h</span></p>
                </div>

                <div style="background: linear-gradient(135deg, var(--primary-color), #1a2f5a); color: white; padding: 2rem; border-radius: 8px; margin-bottom: 2rem;">
                    <h4 style="margin-bottom: 0.5rem;">📧 Email</h4>
                    <p><a href="mailto:contato@duostride.com.br" style="color: var(--secondary-color); text-decoration: none;">contato@duostride.com.br</a><br>
                    <a href="mailto:vendas@duostride.com.br" style="color: var(--secondary-color); text-decoration: none;">vendas@duostride.com.br</a></p>
                </div>

                <div style="background: linear-gradient(135deg, var(--primary-color), #1a2f5a); color: white; padding: 2rem; border-radius: 8px;">
                    <h4 style="margin-bottom: 0.5rem;">🕐 Horário de Funcionamento</h4>
                    <p>Segunda a Sexta: 08:00 - 18:00<br>Sábado: 09:00 - 13:00<br>Domingo: Fechado<br><br><span style="opacity: 0.8;">Suporte 24/7 para clientes premium</span></p>
                </div>
            </div>
        </div>
    </section>

    <section style="background: var(--light-bg); padding: 3rem 0; margin: 2rem 0;">
        <div class="container">
            <h2>Departamentos Especializados</h2>
            <div class="cards-grid">
                <div class="card">
                    <h3>💼 Vendas</h3>
                    <p>vendas@duostride.com.br</p>
                    <p style="font-size: 0.9rem; color: #666;">Para informações de produtos, orçamentos e propostas comerciais.</p>
                </div>
                <div class="card">
                    <h3>🛠️ Suporte Técnico</h3>
                    <p>suporte@duostride.com.br</p>
                    <p style="font-size: 0.9rem; color: #666;">Para questões técnicas, troubleshooting e assistência operacional.</p>
                </div>
                <div class="card">
                    <h3>📚 Treinamento</h3>
                    <p>treinamento@duostride.com.br</p>
                    <p style="font-size: 0.9rem; color: #666;">Para programas de capacitação e certificação profissional.</p>
                </div>
                <div class="card">
                    <h3>🤝 Parcerias</h3>
                    <p>parcerias@duostride.com.br</p>
                    <p style="font-size: 0.9rem; color: #666;">Para propostas de parceria estratégica e colaborações.</p>
                </div>
                <div class="card">
                    <h3>🎓 Pesquisa</h3>
                    <p>pesquisa@duostride.com.br</p>
                    <p style="font-size: 0.9rem; color: #666;">Para colaborações acadêmicas e projetos de pesquisa.</p>
                </div>
                <div class="card">
                    <h3>📋 Recursos</h3>
                    <p>recursos@duostride.com.br</p>
                    <p style="font-size: 0.9rem; color: #666;">Para oportunidades de trabalho e desenvolvimento profissional.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="container">
        <h2>Unidades Internacionais</h2>
        <div class="cards-grid" style="margin: 2rem 0;">
            <div class="card">
                <h3>🇧🇷 Brasil</h3>
                <p><strong>São Paulo</strong><br>Av. Tecnológica, 2000<br>+55 (11) 98765-4321</p>
            </div>
            <div class="card">
                <h3>🇺🇸 Estados Unidos</h3>
                <p><strong>San Francisco</strong><br>101 Innovation Drive<br>+1 (415) 555-0100</p>
            </div>
            <div class="card">
                <h3>🇪🇺 Europa</h3>
                <p><strong>Berlim</strong><br>Technologie Strasse 45<br>+49 30 555 0100</p>
            </div>
            <div class="card">
                <h3>🇯🇵 Ásia</h3>
                <p><strong>Tóquio</strong><br>Robotics Plaza Building<br>+81 3 5555 0100</p>
            </div>
        </div>
    </section>

    <section style="background: var(--light-bg); padding: 3rem 0;">
        <div class="container">
            <h2>Perguntas Frequentes</h2>
            <div class="cards-grid" style="margin: 2rem 0;">
                <div class="card">
                    <h3>❓ Qual é o tempo de entrega?</h3>
                    <p>O tempo de entrega varia de 4 a 12 semanas, dependendo do modelo e customizações solicitadas. Consulte conosco para datas específicas.</p>
                </div>
                <div class="card">
                    <h3>❓ Oferecem garantia?</h3>
                    <p>Sim! Todos os produtos têm garantia de 2 anos incluindo peças e mão de obra. Opções de extensão disponíveis.</p>
                </div>
                <div class="card">
                    <h3>❓ É possível testar antes de comprar?</h3>
                    <p>Sim! Oferecemos demonstrações in-loco e período de teste. Entre em contato para agendar.</p>
                </div>
                <div class="card">
                    <h3>❓ Vocês fazem customizações?</h3>
                    <p>Absolutamente! Nossos robôs podem ser totalmente customizados para atender suas necessidades específicas.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
