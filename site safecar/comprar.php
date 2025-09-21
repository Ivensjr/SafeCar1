<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comprar Veículos - SafeCar</title>
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/comprar.css">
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

    <!-- Added video banner section after navbar -->

    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h3>Menu</h3>
            <button class="close-btn" onclick="toggleSidebar()">&times;</button>
        </div>
        <ul class="sidebar-menu">
            <li><a href="index.php">Home</a></li>
            <li><a href="comprar.php" class="active">Comprar</a></li>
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
            <h1>Comprar Veículos</h1>
            <p>Encontre o veículo perfeito para você</p>
        </div>
    </section>

    <section class="cars-section">
        <div class="container">
            <div class="search-filters">
                <div class="search-bar">
                    <input type="text" id="searchInput" placeholder="Buscar por marca, modelo..." class="search-input">
                    <button class="search-btn" id="searchBtn">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
                
                <div class="filters-row">
                    <select id="filterMarca" class="filter-select">
                        <option value="">Todas as marcas</option>
                        <option value="volkswagen">Volkswagen</option>
                        <option value="chevrolet">Chevrolet</option>
                        <option value="fiat">Fiat</option>
                        <option value="ford">Ford</option>
                        <option value="hyundai">Hyundai</option>
                        <option value="toyota">Toyota</option>
                        <option value="honda">Honda</option>
                        <option value="renault">Renault</option>
                        <option value="bmw">BMW</option>
                        <option value="mercedes">Mercedes</option>
                        <option value="audi">Audi</option>
                    </select>

                    <select id="filterModelo" class="filter-select">
                        <option value="">Todos os modelos</option>
                    </select>

                    <input type="number" id="anoMin" placeholder="Ano mín." class="filter-input" min="1990" max="2024">
                    <input type="number" id="anoMax" placeholder="Ano máx." class="filter-input" min="1990" max="2024">

                    <input type="text" id="precoMin" placeholder="Preço mín." class="filter-input">
                    <input type="text" id="precoMax" placeholder="Preço máx." class="filter-input">

                    <select id="filterCombustivel" class="filter-select">
                        <option value="">Combustível</option>
                        <option value="flex">Flex</option>
                        <option value="gasolina">Gasolina</option>
                        <option value="diesel">Diesel</option>
                        <option value="eletrico">Elétrico</option>
                        <option value="hibrido">Híbrido</option>
                    </select>

                    <button class="clear-filters" id="clearFilters">
                        <i class="fas fa-times"></i>
                        Limpar
                    </button>
                </div>
            </div>

            <div class="results-header">
                <div class="results-info">
                    <span id="resultsCount">Carregando...</span>
                </div>
                <div class="sort-options">
                    <select id="sortBy">
                        <option value="relevancia">Relevância</option>
                        <option value="preco-menor">Menor Preço</option>
                        <option value="preco-maior">Maior Preço</option>
                        <option value="ano-novo">Mais Novo</option>
                        <option value="ano-antigo">Mais Antigo</option>
                        <option value="km-menor">Menor KM</option>
                    </select>
                </div>
            </div>

            <div class="cars-grid" id="carsGrid">
                 Cars will be loaded here 
            </div>

            <div class="pagination" id="pagination">
                 Pagination will be loaded here 
            </div>
        </div>
    </section>

    <!-- Updated footer with dark theme and red accents -->
    <footer class="modern-footer">
        <div class="footer-main">
            <div class="footer-container">
                <div class="footer-grid">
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
                            <li><a href="vender.php#avaliacao">Avaliar carro</a></li>
                            <li><a href="vender.php#dicas">Dicas de venda</a></li>
                        </ul>
                    </div>

                    <div class="footer-col">
                        <h4>Ajuda</h4>
                        <ul>
                            <li><a href="sobre.php#contato">Contato</a></li>
                            <li><a href="sobre.php#faq">FAQ</a></li>
                            <li><a href="sobre.php">Sobre nós</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="footer-container">
                <div class="footer-bottom-content">
                    <div class="footer-logo">
                        <img src="img/logo.png" alt="SafeCar" style="max-width:120px;">
                    </div>
                    <p>&copy; 2025 SafeCar. Todos os direitos reservados.</p>
                </div>
            </div>
        </div>
    </footer>


    <script src="js/script.js"></script>
    <script src="js/comprar.js"></script>
</body>
</html>
