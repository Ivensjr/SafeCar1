<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabela FIPE - SafeCar</title>
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/fipe.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
  
    <nav class="navbar">
        <div class="nav-container">
            <button class="login-btn" onclick="window.location.href='login.html'">
                <i class="fas fa-user"></i>
                <span>Entrar</span>
            </button>
            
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
            <li><a href="tabela-fipe.php" class="active">Tabela FIPE</a></li>
            <li><a href="sobre.php">Sobre</a></li>
            <li><a href="cadastro.php">Cadastrar</a></li>
        </ul>
    </div>

    <div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

    <section class="page-header">
        <div class="container">
            <h1>Consulte a Tabela FIPE</h1>
            <p>Obtenha o valor médio de mercado do seu veículo de forma rápida e precisa</p>
        </div>
    </section>

    <section class="fipe-section">
        <div class="container">
            <div class="fipe-form-container">
                <div class="form-header">
                    <h2>Avalie seu veículo</h2>
                    <p>Selecione as características do veículo para consultar o valor FIPE.</p>
                </div>
                <form id="fipeForm">
                    <div class="fipe-form">
                        <div class="form-group">
                            <label for="vehicleType">Tipo de Veículo</label>
                            <select id="vehicleType" class="form-control" required>
                                <option value="">Selecione o tipo</option>
                                <option value="carros">Carro</option>
                                <option value="motos">Moto</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="brand">Marca</label>
                            <select id="brand" class="form-control" disabled required>
                                <option value="">Selecione a marca</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="model">Modelo</label>
                            <select id="model" class="form-control" disabled required>
                                <option value="">Selecione o modelo</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="year">Ano</label>
                            <select id="year" class="form-control" disabled required>
                                <option value="">Selecione o ano</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="consult-button" id="consultButton">
                        <i class="fas fa-search"></i> Consultar Valor FIPE
                    </button>
                </form>

                <div class="loading-container" id="loadingContainer" style="display: none">
                    <div class="spinner"></div>
                    <p>Consultando Tabela FIPE...</p>
                </div>

                <div class="results-container" id="resultsContainer" style="display: none">
                    <div class="result-card">
                        <div class="result-header">
                            <h3>Resultado da Consulta</h3>
                        </div>
                        <div class="result-content">
                            <div class="vehicle-info">
                                <h4 id="vehicleName"></h4>
                                <div class="info-grid">
                                    <div class="info-item">
                                        <span class="label">Marca:</span>
                                        <span id="resultBrand"></span>
                                    </div>
                                    <div class="info-item">
                                        <span class="label">Modelo:</span>
                                        <span id="resultModel"></span>
                                    </div>
                                    <div class="info-item">
                                        <span class="label">Ano Modelo:</span>
                                        <span id="resultYear"></span>
                                    </div>
                                    <div class="info-item">
                                        <span class="label">Combustível:</span>
                                        <span id="resultFuel"></span>
                                    </div>
                                    <div class="info-item">
                                        <span class="label">Código FIPE:</span>
                                        <span id="resultFipeCode"></span>
                                    </div>
                                    <div class="info-item">
                                        <span class="label">Mês de Referência:</span>
                                        <span id="resultReferenceMonth"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="price-info">
                                <p class="price-label">Valor FIPE:</p>
                                <p class="price-value" id="resultPrice"></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="error-container" id="errorContainer" style="display: none">
                    <div class="error-card">
                        <i class="fas fa-exclamation-triangle"></i>
                        <h3 id="errorMessageTitle">Erro na Consulta</h3>
                        <p id="errorMessageText">Não foi possível consultar o valor FIPE. Tente novamente mais tarde.</p>
                        <button class="retry-button" onclick="resetForm()">Tentar Novamente</button>
                    </div>
                </div>
            </div>

            <div class="info-section">
                <div class="info-card">
                    <h3>O que é a Tabela FIPE?</h3>
                    <p>
                        A Tabela FIPE é um indicador de preços médios de veículos no mercado nacional. Ela serve como um
                        parâmetro para negociações e avaliações, sendo atualizada mensalmente.
                    </p>
                </div>
                <div class="info-card">
                    <h3>Como usar a Tabela FIPE?</h3>
                    <p>
                        Selecione o tipo de veículo, a marca, o modelo e o ano. O sistema buscará o valor médio de mercado
                        para o veículo selecionado, ajudando você a ter uma base para compra ou venda.
                    </p>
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
    <script src="js/tabela-fipe.js"></script>
</body>
</html>
