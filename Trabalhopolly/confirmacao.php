<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmação de Agendamento - Assistência Técnica</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Estilos gerais */
        :root {
            --primary: #3498db;
            --secondary: #2c3e50;
            --accent: #e74c3c;
            --success: #27ae60;
            --warning: #f39c12;
            --light: #ecf0f1;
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
            max-width: 1000px;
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
            text-align: center;
        }
        
        .logo {
            font-size: 32px;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .logo i {
            margin-right: 10px;
            color: var(--accent);
        }
        
        .logo span {
            color: var(--accent);
        }
        
        /* Seções */
        section {
            background-color: white;
            margin: 30px 0;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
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
        
        /* Informações do agendamento */
        .appointment-info {
            margin: 25px 0;
        }
        
        .info-item {
            margin-bottom: 25px;
            padding-bottom: 25px;
            border-bottom: 1px solid var(--light);
            display: flex;
        }
        
        .info-icon {
            width: 50px;
            font-size: 24px;
            color: var(--primary);
            display: flex;
            align-items: flex-start;
            justify-content: center;
        }
        
        .info-content {
            flex: 1;
        }
        
        .info-label {
            font-weight: bold;
            color: var(--dark);
            display: block;
            margin-bottom: 8px;
            font-size: 18px;
        }
        
        .info-value {
            font-size: 18px;
            color: var(--secondary);
        }
        
        /* Mensagem de confirmação */
        .confirmation-message {
            background: linear-gradient(135deg, #d4edda, #c3e6cb);
            color: #155724;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 30px;
            border-left: 5px solid var(--success);
            text-align: center;
        }
        
        .confirmation-message h2 {
            color: #155724;
            border-bottom: none;
            margin-bottom: 15px;
            justify-content: center;
        }
        
        .confirmation-number {
            background: white;
            color: var(--success);
            padding: 10px 20px;
            border-radius: 30px;
            font-weight: bold;
            font-size: 20px;
            display: inline-block;
            margin: 15px 0;
        }
        
        /* Botões */
        .buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 35px;
            flex-wrap: wrap;
        }
        
        .button {
            background: linear-gradient(to right, var(--primary), var(--secondary));
            color: white;
            border: none;
            padding: 18px 35px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 18px;
            font-weight: 600;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
            min-width: 220px;
        }
        
        .button:hover {
            transform: translateY(-3px);
            box-shadow: 0 7px 15px rgba(0, 0, 0, 0.15);
        }
        
        .button i {
            margin-right: 10px;
        }
        
        .button-secondary {
            background: linear-gradient(to right, #95a5a6, #7f8c8d);
        }
        
        .button-success {
            background: linear-gradient(to right, var(--success), #2ecc71);
        }
        
        /* Próximos passos */
        .next-steps {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 10px;
            margin-top: 30px;
        }
        
        .next-steps h3 {
            color: var(--secondary);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }
        
        .next-steps h3 i {
            margin-right: 10px;
            color: var(--primary);
        }
        
        .steps-list {
            list-style: none;
        }
        
        .steps-list li {
            margin-bottom: 15px;
            padding-left: 30px;
            position: relative;
        }
        
        .steps-list li::before {
            content: "✓";
            position: absolute;
            left: 0;
            color: var(--success);
            font-weight: bold;
            font-size: 18px;
        }
        
        /* Rodapé */
        footer {
            background: linear-gradient(135deg, var(--secondary), var(--dark));
            color: white;
            padding: 30px 0 20px;
            margin-top: 50px;
            text-align: center;
        }
        
        /* Responsividade */
        @media (max-width: 768px) {
            .info-item {
                flex-direction: column;
            }
            
            .info-icon {
                margin-bottom: 10px;
                justify-content: flex-start;
            }
            
            .buttons {
                flex-direction: column;
            }
            
            .button {
                width: 100%;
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
        
        /* Status do agendamento */
        .status-badge {
            display: inline-block;
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: bold;
            margin-left: 10px;
        }
        
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-confirmed {
            background: #d1ecf1;
            color: #0c5460;
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="logo"><i class="fas fa-tools"></i>Assistência<span>Técnica</span></div>
            <p>Confirmação de Agendamento</p>
        </div>
    </header>

    <div class="container">
        <section class="fade-in">
            <div class="confirmation-message">
                <h2><i class="fas fa-check-circle"></i>Agendamento Confirmado com Sucesso!</h2>
                <p>Obrigado por escolher nossos serviços. Seu agendamento foi registrado em nosso sistema.</p>
                <div class="confirmation-number">
                    Nº do Agendamento: #<?php echo rand(1000, 9999); ?>
                </div>
                <p>Entraremos em contato em até 2 horas úteis para confirmar os detalhes do atendimento.</p>
            </div>
            
            <h2><i class="fas fa-clipboard-list"></i>Detalhes do Agendamento</h2>
            
            <div class="appointment-info">
                <?php
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    // Coletar dados do formulário
                    $nome = htmlspecialchars($_POST['nome']);
                    $telefone = htmlspecialchars($_POST['telefone']);
                    $email = htmlspecialchars($_POST['email']);
                    $aparelho = htmlspecialchars($_POST['aparelho']);
                    $data = htmlspecialchars($_POST['data']);
                    $horario = htmlspecialchars($_POST['horario']);
                    $endereco = htmlspecialchars($_POST['endereco']);
                    $problema = htmlspecialchars($_POST['problema']);
                    $urgencia = htmlspecialchars($_POST['urgencia']);
                    
                    // Gerar número de agendamento aleatório
                    $numero_agendamento = rand(1000, 9999);
                    
                    // Converter o nome do aparelho para formato mais legível
                    $nomesAparelhos = [
                        'geladeira' => 'Geladeira',
                        'microondas' => 'Micro-ondas',
                        'maquina_lavar' => 'Máquina de Lavar',
                        'fogao' => 'Fogão',
                        'ar_condicionado' => 'Ar Condicionado',
                        'outro' => 'Outro Eletrodoméstico'
                    ];
                    
                    $aparelhoFormatado = isset($nomesAparelhos[$aparelho]) ? $nomesAparelhos[$aparelho] : $aparelho;
                    
                    // Formatar a data
                    $dataFormatada = date('d/m/Y', strtotime($data));
                    
                    // Definir nível de urgência
                    $niveisUrgencia = [
                        'baixa' => 'Baixa',
                        'media' => 'Média',
                        'alta' => 'Alta'
                    ];
                    
                    $urgenciaFormatada = isset($niveisUrgencia[$urgencia]) ? $niveisUrgencia[$urgencia] : $urgencia;
                    
                    // Exibir informações
                    echo "<div class='info-item'>";
                    echo "<div class='info-icon'><i class='fas fa-user'></i></div>";
                    echo "<div class='info-content'>";
                    echo "<span class='info-label'>Nome do Cliente:</span>";
                    echo "<div class='info-value'>$nome</div>";
                    echo "</div>";
                    echo "</div>";
                    
                    echo "<div class='info-item'>";
                    echo "<div class='info-icon'><i class='fas fa-phone'></i></div>";
                    echo "<div class='info-content'>";
                    echo "<span class='info-label'>Telefone para Contato:</span>";
                    echo "<div class='info-value'>$telefone</div>";
                    echo "</div>";
                    echo "</div>";
                    
                    if (!empty($email)) {
                        echo "<div class='info-item'>";
                        echo "<div class='info-icon'><i class='fas fa-envelope'></i></div>";
                        echo "<div class='info-content'>";
                        echo "<span class='info-label'>E-mail:</span>";
                        echo "<div class='info-value'>$email</div>";
                        echo "</div>";
                        echo "</div>";
                    }
                    
                    echo "<div class='info-item'>";
                    echo "<div class='info-icon'><i class='fas fa-tv'></i></div>";
                    echo "<div class='info-content'>";
                    echo "<span class='info-label'>Tipo de Aparelho:</span>";
                    echo "<div class='info-value'>$aparelhoFormatado</div>";
                    echo "</div>";
                    echo "</div>";
                    
                    echo "<div class='info-item'>";
                    echo "<div class='info-icon'><i class='fas fa-calendar-day'></i></div>";
                    echo "<div class='info-content'>";
                    echo "<span class='info-label'>Data do Atendimento:</span>";
                    echo "<div class='info-value'>$dataFormatada às $horario</div>";
                    echo "</div>";
                    echo "</div>";
                    
                    echo "<div class='info-item'>";
                    echo "<div class='info-icon'><i class='fas fa-map-marker-alt'></i></div>";
                    echo "<div class='info-content'>";
                    echo "<span class='info-label'>Endereço para Atendimento:</span>";
                    echo "<div class='info-value'>$endereco</div>";
                    echo "</div>";
                    echo "</div>";
                    
                    echo "<div class='info-item'>";
                    echo "<div class='info-icon'><i class='fas fa-exclamation-triangle'></i></div>";
                    echo "<div class='info-content'>";
                    echo "<span class='info-label'>Descrição do Problema:</span>";
                    echo "<div class='info-value'>$problema</div>";
                    echo "</div>";
                    echo "</div>";
                    
                    echo "<div class='info-item'>";
                    echo "<div class='info-icon'><i class='fas fa-exclamation-circle'></i></div>";
                    echo "<div class='info-content'>";
                    echo "<span class='info-label'>Nível de Urgência:</span>";
                    echo "<div class='info-value'>$urgenciaFormatada <span class='status-badge status-pending'>Pendente</span></div>";
                    echo "</div>";
                    echo "</div>";
                    
                    // Aqui você pode adicionar código para salvar no banco de dados
                    // Exemplo de como seria:
                    /*
                    $servername = "localhost";
                    $username = "seu_usuario";
                    $password = "sua_senha";
                    $dbname = "assistencia_tecnica";
                    
                    // Criar conexão
                    $conn = new mysqli($servername, $username, $password, $dbname);
                    
                    // Verificar conexão
                    if ($conn->connect_error) {
                        die("Conexão falhou: " . $conn->connect_error);
                    }
                    
                    $sql = "INSERT INTO agendamentos (numero_agendamento, nome, telefone, email, aparelho, data, horario, endereco, problema, urgencia)
                    VALUES ('$numero_agendamento', '$nome', '$telefone', '$email', '$aparelho', '$data', '$horario', '$endereco', '$problema', '$urgencia')";
                    
                    if ($conn->query($sql) === TRUE) {
                        echo "<div class='confirmation-message' style='margin-top: 20px;'>";
                        echo "<p><i class='fas fa-database'></i> Agendamento salvo no banco de dados com sucesso!</p>";
                        echo "</div>";
                    } else {
                        echo "<div class='confirmation-message' style='background:linear-gradient(135deg, #f8d7da, #f5c6cb); color:#721c24; border-left:5px solid #e74c3c; margin-top:20px;'>";
                        echo "<p><i class='fas fa-exclamation-triangle'></i> Erro ao salvar no banco de dados: " . $conn->error . "</p>";
                        echo "</div>";
                    }
                    
                    $conn->close();
                    */
                } else {
                    echo "<div class='confirmation-message' style='background:linear-gradient(135deg, #f8d7da, #f5c6cb); color:#721c24; border-left:5px solid #e74c3c;'>";
                    echo "<h2><i class='fas fa-exclamation-triangle'></i>Nenhum Dado Recebido</h2>";
                    echo "<p>Por favor, preencha o formulário de agendamento primeiro.</p>";
                    echo "</div>";
                }
                ?>
            </div>
            
            <div class="next-steps">
                <h3><i class="fas fa-list-ol"></i>Próximos Passos</h3>
                <ul class="steps-list">
                    <li>Nossa equipe entrará em contato em até 2 horas úteis para confirmar o agendamento</li>
                    <li>No dia do atendimento, nosso técnico chegará no horário agendado</li>
                    <li>Será realizado um diagnóstico do problema e apresentado um orçamento</li>
                    <li>Após sua aprovação, o conserto será realizado no local</li>
                    <li>O pagamento será feito após a conclusão do serviço</li>
                </ul>
            </div>
            
            <div class="buttons">
                <a href="index.php" class="button"><i class="fas fa-calendar-plus"></i>Fazer Novo Agendamento</a>
                <a href="index.php" class="button button-secondary"><i class="fas fa-home"></i>Voltar para a Página Inicial</a>
                <a href="#" class="button button-success" onclick="window.print()"><i class="fas fa-print"></i>Imprimir Comprovante</a>
            </div>
        </section>
    </div>

    <footer>
        <div class="container">
            <p>&copy; 2023 Assistência Técnica - Todos os direitos reservados</p>
            <p>Telefone: (11) 3333-4444 | Email: contato@assistenciatecnica.com</p>
        </div>
    </footer>

    <script>
        // Script para funcionalidades da página de confirmação
        document.addEventListener('DOMContentLoaded', function() {
            // Adicionar efeito de impressão
            const printButton = document.querySelector('.button-success');
            printButton.addEventListener('click', function(e) {
                e.preventDefault();
                window.print();
            });
            
            // Animar a entrada dos elementos
            const elements = document.querySelectorAll('.info-item, .next-steps');
            elements.forEach((element, index) => {
                element.style.animationDelay = `${index * 0.1}s`;
                element.classList.add('fade-in');
            });
        });
    </script>
</body>
</html>