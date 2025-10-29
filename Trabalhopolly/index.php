<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assistência Técnica - Agendamento</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Estilos gerais */
        :root {
            --primary: #3498db;
            --secondary: #2c3e50;
            --accent: #1c66f0ff;
            --success: #27ae60;
            --warning: #f39c12;
            --light: #8ea5e4ff;
            --dark: #34495e;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4efe9 100%);
            color: #333;
            line-height: 1.6;
            min-height: 100vh;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        /* Cabeçalho */
        header {
            background: linear-gradient(135deg, var(--secondary), var(--primary));
            color: white;
            padding: 25px 0;
            border-bottom: 4px solid var(--accent);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            position: relative;
            overflow: hidden;
        }
        
        header::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--accent), var(--warning), var(--success), var(--primary));
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .logo {
            font-size: 32px;
            font-weight: bold;
            display: flex;
            align-items: center;
        }
        
        .logo i {
            margin-right: 10px;
            color: var(--accent);
        }
        
        .logo span {
            color: var(--accent);
        }
        
        .tagline {
            font-size: 16px;
            opacity: 0.9;
            margin-top: 5px;
        }
        
        .header-badge {
            background: var(--accent);
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
        }
        
        .header-badge i {
            margin-right: 5px;
        }
        
        /* Navegação */
        nav {
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .nav-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
        }
        
        .nav-links {
            display: flex;
            list-style: none;
        }
        
        .nav-links li {
            margin-left: 25px;
        }
        
        .nav-links a {
            text-decoration: none;
            color: var(--dark);
            font-weight: 600;
            transition: color 0.3s;
            display: flex;
            align-items: center;
        }
        
        .nav-links a:hover {
            color: var(--primary);
        }
        
        .nav-links a i {
            margin-right: 8px;
        }
        
        /* Seções */
        section {
            background-color: white;
            margin: 30px 0;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        section:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
        }
        
        h2 {
            color: var(--secondary);
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 3px solid var(--light);
            font-size: 28px;
            display: flex;
            align-items: center;
        }
        
        h2 i {
            margin-right: 12px;
            color: var(--primary);
        }
        
        /* Formulário */
        .form-group {
            margin-bottom: 25px;
            position: relative;
        }
        
        label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: var(--dark);
            display: flex;
            align-items: center;
        }
        
        label i {
            margin-right: 8px;
            color: var(--primary);
        }
        
        input, select, textarea {
            width: 100%;
            padding: 16px;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s;
        }
        
        input:focus, select:focus, textarea:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
            outline: none;
        }
        
        textarea {
            height: 140px;
            resize: vertical;
        }
        
        .form-row {
            display: flex;
            gap: 20px;
        }
        
        .form-row .form-group {
            flex: 1;
        }
        
        button {
            background: linear-gradient(to right, var(--primary), var(--secondary));
            color: white;
            border: none;
            padding: 18px 35px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 18px;
            font-weight: 600;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            margin-top: 15px;
            position: relative;
            overflow: hidden;
        }
        
        button::before {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: 0.5s;
        }
        
        button:hover::before {
            left: 100%;
        }
        
        button:hover {
            transform: translateY(-3px);
            box-shadow: 0 7px 15px rgba(0, 0, 0, 0.15);
        }
        
        button i {
            margin-right: 10px;
        }
        
        /* Serviços */
        .services {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        .service-item {
            padding: 25px 20px;
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            border-radius: 10px;
            text-align: center;
            font-weight: 600;
            color: var(--dark);
            border-left: 5px solid var(--primary);
            transition: all 0.3s;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        
        .service-item:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
        }
        
        .service-icon {
            font-size: 40px;
            margin-bottom: 15px;
            color: var(--primary);
        }
        
        .service-item:hover .service-icon {
            color: white;
        }
        
        /* Informações de contato */
        .contact-info {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 25px;
        }
        
        .contact-item {
            padding: 25px 20px;
            background-color: var(--light);
            border-radius: 10px;
            text-align: center;
            transition: all 0.3s;
        }
        
        .contact-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
        }
        
        .contact-item i {
            font-size: 40px;
            color: var(--primary);
            margin-bottom: 15px;
        }
        
        .contact-item h3 {
            margin-bottom: 10px;
            color: var(--secondary);
        }
        
        /* Depoimentos */
        .testimonials {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
            margin-top: 25px;
        }
        
        .testimonial {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            padding: 25px;
            border-radius: 10px;
            border-left: 5px solid var(--success);
            position: relative;
        }
        
        .testimonial::before {
            content: """;
            font-size: 80px;
            color: var(--light);
            position: absolute;
            top: -20px;
            left: 10px;
            font-family: Georgia, serif;
        }
        
        .testimonial-text {
            font-style: italic;
            margin-bottom: 15px;
            position: relative;
            z-index: 1;
        }
        
        .testimonial-author {
            font-weight: bold;
            color: var(--secondary);
            display: flex;
            align-items: center;
        }
        
        .testimonial-author i {
            margin-right: 8px;
            color: var(--success);
        }
        
        /* FAQ */
        .faq-item {
            margin-bottom: 20px;
            border: 1px solid var(--light);
            border-radius: 8px;
            overflow: hidden;
        }
        
        .faq-question {
            background: var(--light);
            padding: 18px 20px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: background 0.3s;
        }
        
        .faq-question:hover {
            background: #dfe6e9;
        }
        
        .faq-answer {
            padding: 20px;
            background: white;
            display: none;
        }
        
        .faq-item.active .faq-answer {
            display: block;
        }
        
        .faq-item.active .faq-question i {
            transform: rotate(180deg);
        }
        
        .faq-question i {
            transition: transform 0.3s;
        }
        
        /* Rodapé */
        footer {
            background: linear-gradient(135deg, var(--secondary), var(--dark));
            color: white;
            padding: 40px 0 20px;
            margin-top: 50px;
        }
        
        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .footer-section h3 {
            margin-bottom: 20px;
            color: var(--primary);
            font-size: 20px;
            display: flex;
            align-items: center;
        }
        
        .footer-section h3 i {
            margin-right: 10px;
        }
        
        .footer-section p {
            margin-bottom: 15px;
        }
        
        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        
        .social-links a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .social-links a:hover {
            background: var(--accent);
            transform: translateY(-3px);
        }
        
        .footer-bottom {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }
        
        /* Progresso do formulário */
        .form-progress {
            display: flex;
            margin-bottom: 30px;
            position: relative;
        }
        
        .form-progress::before {
            content: "";
            position: absolute;
            top: 15px;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--light);
            z-index: 1;
        }
        
        .progress-step {
            flex: 1;
            text-align: center;
            position: relative;
            z-index: 2;
        }
        
        .progress-step .step-number {
            width: 34px;
            height: 34px;
            background: var(--light);
            color: var(--dark);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 8px;
            font-weight: bold;
            transition: all 0.3s;
        }
        
        .progress-step.active .step-number {
            background: var(--primary);
            color: white;
        }
        
        .progress-step.completed .step-number {
            background: var(--success);
            color: white;
        }
        
        .step-label {
            font-size: 14px;
            color: var(--dark);
            font-weight: 500;
        }
        
        .progress-step.active .step-label {
            color: var(--primary);
            font-weight: 600;
        }
        
        /* Responsividade */
        @media (max-width: 992px) {
            .header-content {
                flex-direction: column;
                text-align: center;
            }
            
            .header-badge {
                margin-top: 15px;
            }
            
            .nav-container {
                flex-direction: column;
            }
            
            .nav-links {
                margin-top: 15px;
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .nav-links li {
                margin: 5px 10px;
            }
        }
        
        @media (max-width: 768px) {
            .form-row {
                flex-direction: column;
                gap: 0;
            }
            
            section {
                padding: 25px 20px;
            }
            
            h2 {
                font-size: 24px;
            }
        }
        
        @media (max-width: 480px) {
            .services {
                grid-template-columns: 1fr;
            }
            
            .contact-info {
                grid-template-columns: 1fr;
            }
            
            .testimonials {
                grid-template-columns: 1fr;
            }
        }
        
        /* Animações */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .fade-in {
            animation: fadeIn 0.6s ease-out;
        }
        
        /* Mensagens de sistema */
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left: 5px solid #27ae60;
        }
        
        .alert-warning {
            background: #fff3cd;
            color: #856404;
            border-left: 5px solid #f39c12;
        }
        
        .alert i {
            margin-right: 10px;
            font-size: 20px;
        }
        
        /* Contador de caracteres */
        .char-count {
            text-align: right;
            font-size: 14px;
            color: #7f8c8d;
            margin-top: 5px;
        }
        
        .char-count.warning {
            color: #a50000ff;
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <div>
                    <div class="logo"><i class="fas fa-tools"></i>Assistência<span>Técnica</span></div>
                    <div class="tagline">Conserto rápido e garantido dos seus eletrodomésticos</div>
                </div>
                <div class="header-badge">
                    <i class="fas fa-star"></i> Avaliação 4.9/5 pelos clientes
                </div>
            </div>
        </div>
    </header>

    <nav>
        <div class="container nav-container">
            <div class="logo" style="font-size: 24px;">
                <i class="fas fa-tools"></i>Assistência<span>Técnica</span>
            </div>
            <ul class="nav-links">
                <li><a href="#services"><i class="fas fa-concierge-bell"></i>Serviços</a></li>
                <li><a href="#appointment"><i class="fas fa-calendar-check"></i>Agendar</a></li>
                <li><a href="#testimonials"><i class="fas fa-comments"></i>Depoimentos</a></li>
                <li><a href="#faq"><i class="fas fa-question-circle"></i>FAQ</a></li>
                <li><a href="#contact"><i class="fas fa-phone-alt"></i>Contato</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <section id="welcome" class="fade-in">
            <h2><i class="fas fa-home"></i>Bem-vindo à nossa Assistência Técnica</h2>
            <p>Estamos aqui para resolver os problemas dos seus eletrodomésticos de forma rápida e eficiente. Com mais de 10 anos de experiência, nossa equipe especializada está pronta para atender você com qualidade e agilidade.</p>
            
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <div>
                    <strong>Atendimento Rápido:</strong> Garantimos o conserto do seu aparelho em até 48 horas ou o orçamento é grátis!
                </div>
            </div>
        </section>

        <section id="services" class="fade-in">
            <h2><i class="fas fa-concierge-bell"></i>Nossos Serviços</h2>
            <p>Consertamos todos os tipos de eletrodomésticos com peças originais e garantia de 90 dias.</p>
            
            <div class="services">
                <div class="service-item">
                    <i class="fas fa-snowflake service-icon"></i>
                    <div>Geladeira</div>
                </div>
                <div class="service-item">
                    <i class="fas fa-utensils service-icon"></i>
                    <div>Fogão</div>
                </div>
                <div class="service-item">
                    <i class="fas fa-tint service-icon"></i>
                    <div>Máquina de Lavar</div>
                </div>
                <div class="service-item">
                    <i class="fas fa-temperature-high service-icon"></i>
                    <div>Micro-ondas</div>
                </div>
                <div class="service-item">
                    <i class="fas fa-wind service-icon"></i>
                    <div>Ar Condicionado</div>
                </div>
                <div class="service-item">
                    <i class="fas fa-blender service-icon"></i>
                    <div>Liquidificador</div>
                </div>
            </div>
        </section>

        <section id="appointment" class="fade-in">
            <h2><i class="fas fa-calendar-check"></i>Agendar Conserto</h2>
            <p>Preencha todos os campos abaixo para agendar o conserto do seu eletrodoméstico. Entraremos em contato para confirmar o agendamento.</p>
            
            <div class="form-progress">
                <div class="progress-step active">
                    <div class="step-number">1</div>
                    <div class="step-label">Dados Pessoais</div>
                </div>
                <div class="progress-step">
                    <div class="step-number">2</div>
                    <div class="step-label">Detalhes do Serviço</div>
                </div>
                <div class="progress-step">
                    <div class="step-number">3</div>
                    <div class="step-label">Confirmação</div>
                </div>
            </div>
            
            <form action="confirmacao.php" method="POST" id="appointment-form">
                <div class="form-row">
                    <div class="form-group">
                        <label for="nome"><i class="fas fa-user"></i>Nome Completo:</label>
                        <input type="text" id="nome" name="nome" placeholder="Digite seu nome completo" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="telefone"><i class="fas fa-phone"></i>Telefone para Contato:</label>
                        <input type="tel" id="telefone" name="telefone" placeholder="(00) 00000-0000" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="email"><i class="fas fa-envelope"></i>E-mail:</label>
                        <input type="email" id="email" name="email" placeholder="seuemail@exemplo.com">
                    </div>
                    
                    <div class="form-group">
                        <label for="aparelho"><i class="fas fa-tv"></i>Tipo de Aparelho:</label>
                        <select id="aparelho" name="aparelho" required>
                            <option value="">Selecione o aparelho</option>
                            <option value="geladeira">Geladeira</option>
                            <option value="microondas">Micro-ondas</option>
                            <option value="maquina_lavar">Máquina de Lavar</option>
                            <option value="fogao">Fogão</option>
                            <option value="ar_condicionado">Ar Condicionado</option>
                            <option value="outro">Outro</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="data"><i class="fas fa-calendar-day"></i>Data Preferida para o Atendimento:</label>
                        <input type="date" id="data" name="data" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="horario"><i class="fas fa-clock"></i>Horário Preferido:</label>
                        <select id="horario" name="horario" required>
                            <option value="">Selecione um horário</option>
                            <option value="08:00">08:00 - 10:00</option>
                            <option value="10:00">10:00 - 12:00</option>
                            <option value="13:00">13:00 - 15:00</option>
                            <option value="15:00">15:00 - 17:00</option>
                            <option value="17:00">17:00 - 19:00</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="endereco"><i class="fas fa-map-marker-alt"></i>Endereço para Atendimento:</label>
                    <input type="text" id="endereco" name="endereco" placeholder="Rua, número, bairro, cidade..." required>
                </div>
                
                <div class="form-group">
                    <label for="problema"><i class="fas fa-exclamation-triangle"></i>Descrição do Problema:</label>
                    <textarea id="problema" name="problema" placeholder="Descreva detalhadamente o problema do seu eletrodoméstico..." required maxlength="500"></textarea>
                    <div class="char-count" id="char-count">0/500 caracteres</div>
                </div>
                
                <div class="form-group">
                    <label for="urgencia"><i class="fas fa-exclamation-circle"></i>Nível de Urgência:</label>
                    <select id="urgencia" name="urgencia">
                        <option value="baixa">Baixa - Pode aguardar alguns dias</option>
                        <option value="media" selected>Média - Gostaria de resolver em breve</option>
                        <option value="alta">Alta - Preciso de atendimento urgente</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="newsletter" checked>
                        <i class="fas fa-newspaper"></i>Desejo receber promoções e dicas por e-mail
                    </label>
                </div>
                
                <button type="submit"><i class="fas fa-calendar-plus"></i>Agendar Conserto</button>
            </form>
        </section>

        <section id="testimonials" class="fade-in">
            <h2><i class="fas fa-comments"></i>O que nossos clientes dizem</h2>
            <p>Confira alguns depoimentos de clientes satisfeitos com nossos serviços.</p>
            
            <div class="testimonials">
                <div class="testimonial">
                    <div class="testimonial-text">
                        "Minha geladeira quebrou no final de semana e pensei que ia perder todos os alimentos. Liguei para a Assistência Técnica e em menos de 2 horas um técnico estava na minha casa. Profissional incrível, resolveu o problema rapidamente!"
                    </div>
                    <div class="testimonial-author">
                        <i class="fas fa-user"></i>Maria Silva - Jardim das Flores
                    </div>
                </div>
                
                <div class="testimonial">
                    <div class="testimonial-text">
                        "Já usei o serviço deles três vezes para consertar diferentes aparelhos. Sempre muito prestativos, com preços justos e o trabalho fica perfeito. Recomendo para todos os meus amigos e familiares!"
                    </div>
                    <div class="testimonial-author">
                        <i class="fas fa-user"></i>João Santos - Centro
                    </div>
                </div>
                
                <div class="testimonial">
                    <div class="testimonial-text">
                        "Meu micro-ondas parou de funcionar e eu uso muito no dia a dia. Fiz o agendamento pelo site, foi super fácil. O técnico veio no horário marcado, consertou na hora e ainda deu dicas de como conservar melhor o aparelho."
                    </div>
                    <div class="testimonial-author">
                        <i class="fas fa-user"></i>Ana Oliveira - Vila Nova
                    </div>
                </div>
            </div>
        </section>

        <section id="faq" class="fade-in">
            <h2><i class="fas fa-question-circle"></i>Perguntas Frequentes</h2>
            <p>Tire suas dúvidas sobre nossos serviços e agendamentos.</p>
            
            <div class="faq-list">
                <div class="faq-item">
                    <div class="faq-question">
                        <span>Quanto tempo leva para o conserto do meu aparelho?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Na maioria dos casos, conseguimos realizar o conserto no mesmo dia da visita. Caso sejam necessárias peças especiais, o prazo pode ser estendido para 2-3 dias úteis.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <span>Vocês dão garantia no serviço prestado?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Sim, oferecemos garantia de 90 dias para todos os serviços realizados. A garantia cão defeitos de mão de obra e peças instaladas por nossa equipe.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <span>Como funciona o orçamento?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>O orçamento é gratuito. Nosso técnico avalia o problema e apresenta o valor do conserto antes de iniciar qualquer serviço. Você só paga se autorizar o reparo.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <span>Atendem em finais de semana e feriados?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Sim, realizamos atendimentos emergenciais aos sábados, domingos e feriados com acréscimo no valor do serviço. Entre em contato para verificar disponibilidade.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="contact" class="fade-in">
            <h2><i class="fas fa-phone-alt"></i>Entre em Contato</h2>
            <p>Estamos à disposição para esclarecer dúvidas e agendar atendimentos.</p>
            
            <div class="contact-info">
                <div class="contact-item">
                    <i class="fas fa-phone"></i>
                    <h3>Telefone</h3>
                    <p>(11) 3333-4444</p>
                </div>
                <div class="contact-item">
                    <i class="fab fa-whatsapp"></i>
                    <h3>WhatsApp</h3>
                    <p>(11) 99999-8888</p>
                </div>
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <h3>Email</h3>
                    <p>contato@assistenciatecnica.com</p>
                </div>
                <div class="contact-item">
                    <i class="fas fa-clock"></i>
                    <h3>Horário de Atendimento</h3>
                    <p>Segunda a Sexta: 8h às 18h</p>
                    <p>Sábado: 8h às 12h</p>
                </div>
            </div>
        </section>
    </div>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3><i class="fas fa-tools"></i>Assistência Técnica</h3>
                    <p>Especializada em conserto de eletrodomésticos há mais de 10 anos no mercado. Qualidade e agilidade no atendimento.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-whatsapp"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="footer-section">
                    <h3><i class="fas fa-concierge-bell"></i>Serviços</h3>
                    <p>Conserto e manutenção de geladeiras, micro-ondas, máquinas de lavar, fogões e outros eletrodomésticos.</p>
                </div>
                <div class="footer-section">
                    <h3><i class="fas fa-map-marker-alt"></i>Localização</h3>
                    <p>Rua das Oficinas, 123 - Centro</p>
                    <p>Belo Horizonte - BH</p>
                    <p>CEP: 01234-567</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2023 Assistência Técnica - Todos os direitos reservados</p>
                <p>Desenvolvido com <i class="fas fa-heart" style="color: #e74c3c;"></i> para nossos clientes</p>
            </div>
        </div>
    </footer>

    <script>
        // Script para funcionalidades avançadas
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('appointment-form');
            const problemaTextarea = document.getElementById('problema');
            const charCount = document.getElementById('char-count');
            const faqItems = document.querySelectorAll('.faq-item');
            
            // Definir data mínima como hoje
            const today = new Date();
            const dd = String(today.getDate()).padStart(2, '0');
            const mm = String(today.getMonth() + 1).padStart(2, '0');
            const yyyy = today.getFullYear();
            const minDate = yyyy + '-' + mm + '-' + dd;
            
            document.getElementById('data').min = minDate;
            
            // Formatação do telefone
            const telefoneInput = document.getElementById('telefone');
            telefoneInput.addEventListener('input', function() {
                let value = telefoneInput.value.replace(/\D/g, '');
                if (value.length <= 11) {
                    if (value.length <= 2) {
                        value = value.replace(/^(\d{0,2})/, '($1');
                    } else if (value.length <= 7) {
                        value = value.replace(/^(\d{2})(\d{0,5})/, '($1) $2');
                    } else {
                        value = value.replace(/^(\d{2})(\d{5})(\d{0,4})/, '($1) $2-$3');
                    }
                    telefoneInput.value = value;
                }
            });
            
            // Contador de caracteres para descrição do problema
            problemaTextarea.addEventListener('input', function() {
                const count = problemaTextarea.value.length;
                charCount.textContent = `${count}/500 caracteres`;
                
                if (count > 450) {
                    charCount.classList.add('warning');
                } else {
                    charCount.classList.remove('warning');
                }
            });
            
            // FAQ - Abrir/fechar itens
            faqItems.forEach(item => {
                const question = item.querySelector('.faq-question');
                question.addEventListener('click', () => {
                    // Fecha todos os outros itens
                    faqItems.forEach(otherItem => {
                        if (otherItem !== item) {
                            otherItem.classList.remove('active');
                        }
                    });
                    
                    // Abre/fecha o item atual
                    item.classList.toggle('active');
                });
            });
            
            // Validação antes do envio
            form.addEventListener('submit', function(event) {
                let valid = true;
                let errorMessage = '';
                
                // Verificar se todos os campos obrigatórios estão preenchidos
                const requiredFields = form.querySelectorAll('[required]');
                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        valid = false;
                        field.style.borderColor = '#e74c3c';
                        errorMessage = 'Por favor, preencha todos os campos obrigatórios.';
                    } else {
                        field.style.borderColor = '#e1e5e9';
                    }
                });
                
                // Verificar se a data é válida (não no passado)
                const dataField = document.getElementById('data');
                if (dataField.value) {
                    const selectedDate = new Date(dataField.value);
                    if (selectedDate < today) {
                        valid = false;
                        dataField.style.borderColor = '#e74c3c';
                        errorMessage = 'Por favor, selecione uma data futura para o atendimento.';
                    }
                }
                
                if (!valid) {
                    event.preventDefault();
                    alert(errorMessage);
                } else {
                    // Adicionar animação de envio
                    const button = form.querySelector('button');
                    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Agendando...';
                    button.disabled = true;
                    
                    // Simular processamento (remover em produção)
                    setTimeout(() => {
                        button.innerHTML = '<i class="fas fa-check"></i> Agendado com Sucesso!';
                    }, 1500);
                }
            });
            
            // Rolagem suave para âncoras
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    const targetId = this.getAttribute('href');
                    if (targetId === '#') return;
                    
                    const targetElement = document.querySelector(targetId);
                    if (targetElement) {
                        window.scrollTo({
                            top: targetElement.offsetTop - 100,
                            behavior: 'smooth'
                        });
                    }
                });
            });
            
            // Animações de entrada ao rolar a página
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('fade-in');
                        observer.unobserve(entry.target);
                    }
                });
            }, observerOptions);
            
            document.querySelectorAll('section').forEach(section => {
                observer.observe(section);
            });
        });
    </script>
</body>
</html>