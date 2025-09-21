<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre - SafeCar</title>
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/about.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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

    <section class="page-header">
        <div class="container">
            <h1>Sobre a SafeCar</h1>
            <p>Conectando pessoas aos seus carros dos sonhos</p>
        </div>
    </section>

    <!-- Simplified about hero -->
    <section class="about-hero">
        <div class="container">
            <div class="hero-content">
                <h2>Sua plataforma de confiança</h2>
                <p> O projeto Safecar foi idealizado e desenvolvido pelo grupo com o objetivo de facilitar o processo de compra e venda de automóveis, além de oferecer novas ferramentas e funcionalidades aos clientes. Os integrantes do grupo são estudantes da ETEC, cursando o técnico em Desenvolvimento de Sistemas, e, com este projeto proposto pelo professor Johnson, puderam adquirir e aplicar diversos conhecimentos ao longo do desenvolvimento.</p>
            </div>
        </div>
    </section>

    <!-- Simplified team section with photos and brief descriptions -->
    <section class="team-section">
        <div class="container">
            <h2>Nossa Equipe</h2>
            <div class="team-grid">
                <div class="team-member">
                    <div class="member-photo">
                        <img src="img/joaopauloleite.jpeg" alt="João">
                    </div>
                    <h3>João</h3>
                    <div class="icon">
                        <a href="https://github.com/jotaskts" target="_blank"><i class="fa-brands fa-github"></i></a>
                        <a href="https://instagram.com/4jotaskt" target="_blank"><i class="fa-brands fa-instagram"></i></a>
                    </div>
                </div>

                <div class="team-member">
                    <div class="member-photo">
                        <img src="https://hebbkx1anhila5yf.public.blob.vercel-storage.com/caua.jpg-enBeUDIiUiwpDAY1nfhUJuOAp1jkCJ.jpeg" alt="Cauã">
                    </div>
                    <h3>Cauã</h3>
                    <div class="icon">
                        <a href="https://github.com/jotaskts" target="_blank"><i class="fa-brands fa-github"></i></a>
                        <a href="https://instagram.com/caua_bortolasse" target="_blank"><i class="fa-brands fa-instagram"></i></a>
                    </div>
                </div>

                <div class="team-member">
                    <div class="member-photo">
                        <img src="img/ivens.jpg" alt="Ivens">
                    </div>
                    <h3>Ivens</h3>
                    <div class="icon">
                        <a href="https://github.com/Ivensjr" target="_blank"><i class="fa-brands fa-github"></i></a>
                        <a href="https://www.instagram.com/lvens_sjr/" target="_blank">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Updated footer with dark theme and red accents -->
    <footer class="modern-footer">
        <div class="footer-main">
            <div class="footer-container">
                <div class="footer-grid">
                    <div class="footer-col">
                        <div class="footer-logo">
                            <img src="/placeholder.svg?height=50&width=120" alt="SafeCar">
                            <p>Seu carro ideal está aqui</p>
                        </div>
                    </div>

                    <div class="footer-col">
                        <h4>Comprar</h4>
                        <ul>
                            <li><a href="comprar.html">Carros novos</a></li>
                            <li><a href="comprar.html">Carros usados</a></li>
                            <li><a href="tabela-fipe.html">Tabela FIPE</a></li>
                        </ul>
                    </div>

                    <div class="footer-col">
                        <h4>Vender</h4>
                        <ul>
                            <li><a href="vender.html">Anunciar grátis</a></li>
                            <li><a href="#avaliacao">Avaliar carro</a></li>
                            <li><a href="#dicas">Dicas de venda</a></li>
                        </ul>
                    </div>

                    <div class="footer-col">
                        <h4>Ajuda</h4>
                        <ul>
                            <li><a href="#contato">Contato</a></li>
                            <li><a href="#faq">FAQ</a></li>
                            <li><a href="sobre.html">Sobre nós</a></li>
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
    <script src="js/sobre.js"></script>
</body>

</html>