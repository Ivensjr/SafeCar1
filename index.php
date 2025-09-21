<?php 
if (session_status() === PHP_SESSION_NONE) session_start(); 
require 'conexao.php';

// Buscar carros em destaque (últimos 6 cadastrados)
$carros_sql = "SELECT v.*, 
               (SELECT f.fotUrl_foto 
                FROM tblFotos_veiculos f 
                WHERE f.fotVeiculo_id = v.id 
                ORDER BY f.id 
                LIMIT 1) as foto_principal
               FROM tblVeiculo v 
               ORDER BY v.id DESC 
               LIMIT 6";
$carros_result = $conn->query($carros_sql);
$carros_destaque = $carros_result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SafeCar - Seu carro ideal</title>
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    
  
    <nav class="navbar">
        <div class="nav-container">
            <?php if (isset($_SESSION['id_usuario'])): ?>
                <button class="login-btn" onclick="window.location.href='area_restrita.php'">
                    <i class="fas fa-user"></i>
                    <span>Perfil</span>
                </button>
            <?php else: ?>
                <button class="login-btn" onclick="window.location.href='login.php'">
                    <i class="fas fa-user"></i>
                    <span>Entrar</span>
                </button>
            <?php endif; ?>
            
            <div class="logo">
                <img src="img/logo.png" alt="SafeCar">
            </div>
            
            <button class="menu-btn" onclick="toggleSidebar()">
                <span class="hamburger"></span>
                <span class="hamburger"></span>
                <span class="hamburger"></span>
            </button>
        </div>
    </nav>

    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h3>Menu</h3>
            <button class="close-btn" onclick="toggleSidebar()">&times;</button>
        </div>
        <ul class="sidebar-menu">
            <li><a href="index.php">Home</a></li>
            <li><a href="comprar.php">Comprar</a></li>
            <li><a href="vender.php">Vender</a></li>
            <li><a href="tabela-fipe.php">Tabela FIPE</a></li>
            <li><a href="sobre.php">Sobre</a></li>
            <?php if (isset($_SESSION['id_usuario'])): ?>
                <li><a href="area_restrita.php">Perfil</a></li>
                <li><a href="logout.php">Sair</a></li>
            <?php else: ?>
                <li><a href="cadastro.php">Cadastrar</a></li>
                <li><a href="login.php">Entrar</a></li>
            <?php endif; ?>
        </ul>
    </div>

    <div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

    <!-- Simplified hero banner -->
    <section class="hero-banner">
        <div class="hero-content">
            <h1>Encontre seu carro ideal</h1>
            <p>Compre, venda ou consulte preços com segurança</p>
        </div>
    </section>

    <!-- Simplified search container -->
    <div class="search-container">
        <div class="search-bar-container">
            <i class="fas fa-search search-icon"></i>
            <input type="text" class="search-bar" placeholder="Buscar marca, modelo ou ano...">
            <button class="search-btn">Buscar</button>
        </div>
    </div>

    <!-- Simplified features section with only 3 main features -->
    <section class="features-section">
        <h2 class="features-title">Por que escolher a <span>SafeCar</span>?</h2>

        <div class="features-cards">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3 class="feature-title">Segurança</h3>
                <p class="feature-description">
                    Veículos verificados e transações seguras
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-car"></i>
                </div>
                <h3 class="feature-title">Variedade</h3>
                <p class="feature-description">
                    Milhares de carros novos e usados
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-handshake"></i>
                </div>
                <h3 class="feature-title">Facilidade</h3>
                <p class="feature-description">
                    Processo simples de compra e venda
                </p>
            </div>
        </div>
    </section>

    <!-- Simplified brands section with fewer brands -->
    <section class="brands-section">
        <h2 class="brands-title">Principais marcas</h2>

        <div class="brands-grid">
            <div class="brand-card" onclick="filterByBrand('volkswagen')">
                <img src="img/volks.png" alt="Volkswagen">
                <span>Volkswagen</span>
            </div>

            <div class="brand-card" onclick="filterByBrand('toyota')">
                <img src="img/toyota.png" alt="Toyota">
                <span>Toyota</span>
            </div>

            <div class="brand-card" onclick="filterByBrand('fiat')">
                <img src="img/fiat-3.svg" alt="Fiat">
                <span>Fiat</span>
            </div>

            <div class="brand-card" onclick="filterByBrand('chevrolet')">
                <img src="img/chevrolet.jpg" alt="Chevrolet">
                <span>Chevrolet</span>
            </div>

            <div class="brand-card" onclick="filterByBrand('honda')">
                <img src="img/honda.jpg" alt="Honda">
                <span>Honda</span>
            </div>

            <div class="brand-card" onclick="filterByBrand('hyundai')">
                <img src="img/hyundai.webp" alt="Hyundai">
                <span>Hyundai</span>
            </div>
        </div>
    </section>

    <!-- Simplified popular cars section with 4 cards -->
    <section class="popular-cars-section">
        <h2 class="popular-cars-title">Carros em destaque</h2>

        <div class="popular-cars-grid">
            <?php if (empty($carros_destaque)): ?>
                <div class="no-cars">
                    <i class="fas fa-car"></i>
                    <h3>Nenhum carro disponível</h3>
                    <p>Seja o primeiro a anunciar seu veículo!</p>
                    <a href="vender.php" class="btn-primary">Anunciar Agora</a>
                </div>
            <?php else: ?>
                <?php foreach ($carros_destaque as $index => $carro): ?>
                    <div class="car-card" id="car-<?= $carro['id'] ?>">
                        <div class="car-image">
                            <?php if ($carro['foto_principal']): ?>
                                <img src="<?= htmlspecialchars($carro['foto_principal']) ?>" alt="<?= htmlspecialchars($carro['veiModelo_nome']) ?>" class="car-img">
                            <?php else: ?>
                                <div class="no-image">
                                    <i class="fas fa-car"></i>
                                    <p>Sem foto</p>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="car-info">
                            <h3 class="car-title"><?= htmlspecialchars($carro['veiModelo_nome']) ?></h3>
                            
                            <?php if ($carro['veiTitulo']): ?>
                                <p class="car-subtitle"><?= htmlspecialchars($carro['veiTitulo']) ?></p>
                            <?php endif; ?>
                            
                            <div class="car-details">
                                <span><?= $carro['veiAno'] ?></span>
                                <span><?= number_format($carro['veiQuilometragem'], 0, ',', '.') ?> km</span>
                            </div>
                            
                            <div class="car-price">R$ <?= number_format($carro['veiPreco'], 2, ',', '.') ?></div>
                            
                            <a href="detalhes-carro.php?id=<?= $carro['id'] ?>" class="car-btn">
                                <i class="fas fa-eye"></i>
                                Ver Detalhes
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

    <!-- Updated footer with dark theme and red accents -->
    <footer class="modern-footer">
        <div class="footer-main">
            <div class="footer-container">
                <div class="footer-grid">
                    <div class="footer-col">
                        <div class="footer-logo">
                            <img src="/logo.png" alt="SafeCar">
                            <p>Seu carro ideal está aqui</p>
                        </div>
                    </div>

                    <div class="footer-col">
                        <h4>Comprar</h4>
                        <ul>
                            <li><a href="comprar.php">Carros novos</a></li>
                            <li><a href="comprar.php">Carros usados</a></li>
                            <li><a href="tabela-fipe.php">Tabela FIPE</a></li>
                        </ul>
                    </div>

                    <div class="footer-col">
                        <h4>Vender</h4>
                        <ul>
                            <li><a href="vender.php">Anunciar grátis</a></li>
                            <li><a href="#avaliacao">Avaliar carro</a></li>
                            <li><a href="#dicas">Dicas de venda</a></li>
                        </ul>
                    </div>

                    <div class="footer-col">
                        <h4>Ajuda</h4>
                        <ul>
                            <li><a href="#contato">Contato</a></li>
                            <li><a href="#faq">FAQ</a></li>
                            <li><a href="sobre.php">Sobre nós</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="footer-container">
                <div class="footer-bottom-content">
                    <p>&copy; 2025 SafeCar. Todos os direitos reservados.</p>
                    <div class="social-icons">
                        <a href="#facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#twitter"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="js/script.js"></script>
</body>

</html>
