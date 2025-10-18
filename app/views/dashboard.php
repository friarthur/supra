<?php 
require __DIR__ . '/../../data/connect.php';
session_start();

// Habilita exibição de erros para debug
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Se não estiver logado, redireciona para login
if (!isset($_SESSION['usuario_id'])) {
    header("Location: /public/index.html");
    exit();
}

// Busca os dados do usuário logado
$stmt = $pdo->prepare('SELECT nome, email FROM usuario WHERE client_id = :id');
$stmt->bindParam(':id', $_SESSION['usuario_id']);
$stmt->execute();
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);


if (!$usuario) {
    session_destroy();
    header("Location: /public/index.html");
    exit();
}
?>
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Toyota Supra A90</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
     <link rel="stylesheet" href="/public/css/dash.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <a href="index.html" class="logo">Supra A90</a>
        <div class="nav-links">
            <a href="index.html">Home</a>
            <a href="configuracoes.html">Configurações</a>
            <a href="suporte.html">Suporte</a>
        </div>
         <div class="user-info">
            <div class="user-avatar"><?= htmlspecialchars($usuario['nome'][0]) ?></div>
            <span class="user-name"><?= htmlspecialchars($usuario['nome']) ?></span>
            <a href="/app/controllers/logout.php" class="logout-btn">Sair</a>
        </div>
    </nav>

    <!-- Dashboard -->
    <main class="dashboard">
        <div class="dashboard-header">
            <h1 class="dashboard-title">Personalize seu Supra</h1>
            <p class="dashboard-subtitle">Configure cada detalhe do seu Toyota Supra A90 Final Edition</p>
        </div>

        <div class="dashboard-content">
            <!-- Visualização do Carro -->
            <div class="car-preview">
                <img src="https://images.unsplash.com/photo-1624704760287-9d4a6c6d6c0d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                     alt="Toyota Supra A90" class="car-image" id="carImage">
            </div>

            <!-- Personalização -->
            <div class="customization">
                <!-- Cores -->
                <div class="custom-section">
                    <h3 class="section-title">
                        <i class="fas fa-palette"></i>
                        Cor do Veículo
                    </h3>
                    <div class="color-options">
                        <div class="color-option color-red active" data-color="red"></div>
                        <div class="color-option color-black" data-color="black"></div>
                        <div class="color-option color-gray" data-color="gray"></div>
                        <div class="color-option color-blue" data-color="blue"></div>
                    </div>
                </div>

                <!-- Itens -->
                <div class="custom-section">
                    <h3 class="section-title">
                        <i class="fas fa-cogs"></i>
                        Pacotes de Performance
                    </h3>
                    <div class="item-options">
                        <div class="item-option" data-item="standard">
                            <div class="item-info">
                                <div class="item-name">Pacote Standard</div>
                                <div class="item-desc">Configuração original de fábrica</div>
                            </div>
                            <div class="item-price">Incluído</div>
                        </div>
                        <div class="item-option active" data-item="sport">
                            <div class="item-info">
                                <div class="item-name">Pacote Sport</div>
                                <div class="item-desc">Suspensão esportiva e escape esportivo</div>
                            </div>
                            <div class="item-price">R$ 15.000</div>
                        </div>
                        <div class="item-option" data-item="premium">
                            <div class="item-info">
                                <div class="item-name">Pacote Premium</div>
                                <div class="item-desc">Interior em couro premium e som JBL</div>
                            </div>
                            <div class="item-price">R$ 25.000</div>
                        </div>
                    </div>
                </div>

                <!-- Rodas -->
                <div class="custom-section">
                    <h3 class="section-title">
                        <i class="fas fa-tachometer-alt"></i>
                        Rodas
                    </h3>
                    <div class="wheel-options">
                        <div class="wheel-option active" data-wheel="standard">
                            <div class="wheel-design"></div>
                        </div>
                        <div class="wheel-option" data-wheel="premium">
                            <div class="wheel-design premium"></div>
                        </div>
                        <div class="wheel-option" data-wheel="sport">
                            <div class="wheel-design sport"></div>
                        </div>
                        <div class="wheel-option" data-wheel="racing">
                            <div class="wheel-design racing"></div>
                        </div>
                    </div>
                </div>

                <!-- Resumo -->
                <div class="summary">
                    <h3 class="summary-title">Resumo do Pedido</h3>
                    <div class="summary-items">
                        <div class="summary-item">
                            <span class="summary-label">Toyota Supra A90 Final Edition</span>
                            <span class="summary-value">R$ 450.000</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Cor: Vermelho</span>
                            <span class="summary-value">Incluído</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Pacote Sport</span>
                            <span class="summary-value">R$ 15.000</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Rodas Standard</span>
                            <span class="summary-value">Incluído</span>
                        </div>
                    </div>
                    <div class="total">
                        <span>Total</span>
                        <span>R$ 465.000</span>
                    </div>
                    <div class="action-buttons">
                        <button class="btn btn-primary">Finalizar Pedido</button>
                        <button class="btn btn-secondary">Salvar Configuração</button>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-logo">Toyota Supra</div>
            <div class="footer-links">
                <a href="index.html">Home</a>
                <a href="#sobre">Sobre</a>
                <a href="#contato">Contato</a>
                <a href="#privacidade">Privacidade</a>
            </div>
            <div class="copyright">
                &copy; 2023 Toyota Supra A90 Final Edition. Todos os direitos reservados.
            </div>
        </div>
    </footer>

    <script>
        // Sistema de personalização
        document.addEventListener('DOMContentLoaded', function() {
            const carImage = document.getElementById('carImage');
            const colorOptions = document.querySelectorAll('.color-option');
            const itemOptions = document.querySelectorAll('.item-option');
            const wheelOptions = document.querySelectorAll('.wheel-option');
            
            // Imagens para cada cor (simulação)
            const carImages = {
                red: '/public/img/supraverm.png',
                black: '/public/img/suprapreto.jpg',
                gray: '/public/img/supracinza.webp',
                blue: '/public/img/supraazul.webp'
            };
            
            // Seleção de cores
            colorOptions.forEach(option => {
                option.addEventListener('click', function() {
                    colorOptions.forEach(opt => opt.classList.remove('active'));
                    this.classList.add('active');
                    
                    const color = this.getAttribute('data-color');
                    carImage.src = carImages[color];
                    
                    // Atualizar resumo
                    updateSummary('Cor', this.classList[1].replace('color-', ''));
                });
            });
            
            // Seleção de itens
            itemOptions.forEach(option => {
                option.addEventListener('click', function() {
                    itemOptions.forEach(opt => opt.classList.remove('active'));
                    this.classList.add('active');
                    
                    const item = this.getAttribute('data-item');
                    updateSummary('Pacote', item);
                });
            });
            
            // Seleção de rodas
            wheelOptions.forEach(option => {
                option.addEventListener('click', function() {
                    wheelOptions.forEach(opt => opt.classList.remove('active'));
                    this.classList.add('active');
                    
                    const wheel = this.getAttribute('data-wheel');
                    updateSummary('Rodas', wheel);
                });
            });
            
            // Atualizar resumo
            function updateSummary(type, value) {
                // Esta função atualizaria o resumo com base nas seleções
                console.log(`${type}: ${value} selecionado`);
            }
            
            // Efeito de hover nas opções
            const allOptions = document.querySelectorAll('.color-option, .item-option, .wheel-option');
            allOptions.forEach(option => {
                option.addEventListener('mouseenter', function() {
                    this.style.transform = 'scale(1.05)';
                });
                
                option.addEventListener('mouseleave', function() {
                    if (!this.classList.contains('active')) {
                        this.style.transform = 'scale(1)';
                    }
                });
            });
        });
    </script>
</body>
</html>