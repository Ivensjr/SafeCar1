<?php 
if (session_status() === PHP_SESSION_NONE) session_start(); 
require 'conexao.php';

// Parâmetros de busca e filtros
$search = $_GET['search'] ?? '';
$marca = $_GET['marca'] ?? '';
$ano_min = $_GET['ano_min'] ?? '';
$ano_max = $_GET['ano_max'] ?? '';
$preco_min = $_GET['preco_min'] ?? '';
$preco_max = $_GET['preco_max'] ?? '';
$combustivel = $_GET['combustivel'] ?? '';
$page = $_GET['page'] ?? 1;
$limit = 12;
$offset = ($page - 1) * $limit;

// Construir query base
$where_conditions = [];
$params = [];
$param_types = '';

if (!empty($search)) {
    $where_conditions[] = "(veiModelo_nome LIKE ? OR veiTitulo LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $param_types .= "ss";
}

if (!empty($marca)) {
    $where_conditions[] = "veiTitulo = ?";
    $params[] = $marca;
    $param_types .= "s";
}

if (!empty($ano_min)) {
    $where_conditions[] = "veiAno >= ?";
    $params[] = $ano_min;
    $param_types .= "s";
}

if (!empty($ano_max)) {
    $where_conditions[] = "veiAno <= ?";
    $params[] = $ano_max;
    $param_types .= "s";
}

if (!empty($preco_min)) {
    $where_conditions[] = "veiPreco >= ?";
    $params[] = $preco_min;
    $param_types .= "d";
}

if (!empty($preco_max)) {
    $where_conditions[] = "veiPreco <= ?";
    $params[] = $preco_max;
    $param_types .= "d";
}

if (!empty($combustivel)) {
    $where_conditions[] = "veiTipo_combustivel = ?";
    $params[] = $combustivel;
    $param_types .= "i";
}

$where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

// Buscar carros
$sql = "SELECT v.*, 
        (SELECT f.fotUrl_foto 
         FROM tblFotos_veiculos f 
         WHERE f.fotVeiculo_id = v.id 
         ORDER BY f.id 
         LIMIT 1) as foto_principal
        FROM tblVeiculo v 
        $where_clause 
        ORDER BY v.id DESC 
        LIMIT ? OFFSET ?";

$params[] = $limit;
$params[] = $offset;
$param_types .= "ii";

$stmt = $conn->prepare($sql);
if (!empty($param_types) && !empty($params)) {
    $stmt->bind_param($param_types, ...$params);
}
$stmt->execute();
$carros = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Contar total de carros para paginação
$count_sql = "SELECT COUNT(*) as total FROM tblVeiculo v $where_clause";
$count_stmt = $conn->prepare($count_sql);
if (!empty($param_types) && count($params) > 2) {
    $count_params = array_slice($params, 0, -2); // Remove limit e offset
    $count_param_types = substr($param_types, 0, -2);
    if (!empty($count_param_types) && !empty($count_params)) {
        $count_stmt->bind_param($count_param_types, ...$count_params);
    }
}
$count_stmt->execute();
$total_carros = $count_stmt->get_result()->fetch_assoc()['total'];
$total_pages = ceil($total_carros / $limit);

// Buscar marcas únicas para o filtro
$marcas_sql = "SELECT DISTINCT veiTitulo FROM tblVeiculo WHERE veiTitulo IS NOT NULL ORDER BY veiTitulo";
$marcas_result = $conn->query($marcas_sql);
$marcas = $marcas_result->fetch_all(MYSQLI_ASSOC);
?>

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
            <form method="GET" class="search-filters">
                <div class="search-bar">
                    <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Buscar por marca, modelo..." class="search-input">
                    <button type="submit" class="search-btn">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
                
                <div class="filters-row">
                    <select name="marca" class="filter-select">
                        <option value="">Todas as marcas</option>
                        <?php foreach ($marcas as $marca_item): ?>
                            <option value="<?= htmlspecialchars($marca_item['vei_marca']) ?>" <?= $marca === $marca_item['vei_marca'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($marca_item['vei_marca']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    
                    <select name="ano_min" class="filter-select">
                        <option value="">Ano mínimo</option>
                        <?php for ($ano = date('Y'); $ano >= 1990; $ano--): ?>
                            <option value="<?= $ano ?>" <?= $ano_min == $ano ? 'selected' : '' ?>><?= $ano ?></option>
                        <?php endfor; ?>
                    </select>
                    
                    <select name="ano_max" class="filter-select">
                        <option value="">Ano máximo</option>
                        <?php for ($ano = date('Y'); $ano >= 1990; $ano--): ?>
                            <option value="<?= $ano ?>" <?= $ano_max == $ano ? 'selected' : '' ?>><?= $ano ?></option>
                        <?php endfor; ?>
                    </select>
                    
                    <select name="preco_min" class="filter-select">
                        <option value="">Preço mínimo</option>
                        <option value="10000" <?= $preco_min == '10000' ? 'selected' : '' ?>>R$ 10.000</option>
                        <option value="20000" <?= $preco_min == '20000' ? 'selected' : '' ?>>R$ 20.000</option>
                        <option value="30000" <?= $preco_min == '30000' ? 'selected' : '' ?>>R$ 30.000</option>
                        <option value="50000" <?= $preco_min == '50000' ? 'selected' : '' ?>>R$ 50.000</option>
                        <option value="100000" <?= $preco_min == '100000' ? 'selected' : '' ?>>R$ 100.000</option>
                    </select>
                    
                    <select name="preco_max" class="filter-select">
                        <option value="">Preço máximo</option>
                        <option value="30000" <?= $preco_max == '30000' ? 'selected' : '' ?>>R$ 30.000</option>
                        <option value="50000" <?= $preco_max == '50000' ? 'selected' : '' ?>>R$ 50.000</option>
                        <option value="100000" <?= $preco_max == '100000' ? 'selected' : '' ?>>R$ 100.000</option>
                        <option value="200000" <?= $preco_max == '200000' ? 'selected' : '' ?>>R$ 200.000</option>
                    </select>
                    
                    <select name="combustivel" class="filter-select">
                        <option value="">Todos os combustíveis</option>
                        <option value="Flex" <?= $combustivel === 'Flex' ? 'selected' : '' ?>>Flex</option>
                        <option value="Gasolina" <?= $combustivel === 'Gasolina' ? 'selected' : '' ?>>Gasolina</option>
                        <option value="Álcool" <?= $combustivel === 'Álcool' ? 'selected' : '' ?>>Álcool</option>
                        <option value="Diesel" <?= $combustivel === 'Diesel' ? 'selected' : '' ?>>Diesel</option>
                        <option value="GNV" <?= $combustivel === 'GNV' ? 'selected' : '' ?>>GNV</option>
                        <option value="Elétrico" <?= $combustivel === 'Elétrico' ? 'selected' : '' ?>>Elétrico</option>
                    </select>
                    
                    <button type="submit" class="search-btn">
                        <i class="fas fa-filter"></i>
                        Filtrar
                    </button>
                    
                    <a href="comprar.php" class="clear-filters">
                        <i class="fas fa-times"></i>
                        Limpar
                    </a>
                </div>
            </form>

            <div class="results-header">
                <div class="results-info">
                    <?= $total_carros ?> veículo(s) encontrado(s)
                </div>
            </div>

            <?php if (empty($carros)): ?>
                <div class="no-results">
                    <i class="fas fa-search"></i>
                    <h3>Nenhum veículo encontrado</h3>
                    <p>Tente ajustar os filtros de busca ou <a href="comprar.php">limpar todos os filtros</a></p>
                </div>
            <?php else: ?>
                <div class="cars-grid">
                    <?php foreach ($carros as $index => $carro): ?>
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
                </div>

                <?php if ($total_pages > 1): ?>
                    <div class="pagination">
                        <?php if ($page > 1): ?>
                            <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page - 1])) ?>" class="page-btn">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                        <?php endif; ?>
                        
                        <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                            <a href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>" 
                               class="page-btn <?= $i == $page ? 'active' : '' ?>">
                                <?= $i ?>
                            </a>
                        <?php endfor; ?>
                        
                        <?php if ($page < $total_pages): ?>
                            <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page + 1])) ?>" class="page-btn">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </section>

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
</body>
</html>