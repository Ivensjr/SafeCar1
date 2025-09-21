<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require 'conexao.php';

$carro_id = $_GET['id'] ?? null;
$carro = null;
$fotos = [];

// Verificar se o usuário está logado
if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}

if ($carro_id) {
    // Buscar dados do carro
    $sql = $conn->prepare("SELECT * FROM tblVeiculo WHERE id_veiculo = ? AND id_usuario = ?");
    $sql->bind_param("ii", $carro_id, $_SESSION['id_usuario']);
    $sql->execute();
    $resultado = $sql->get_result();
    
    if ($resultado->num_rows > 0) {
        $carro = $resultado->fetch_assoc();
        
        // Buscar fotos do carro (desabilitado por enquanto)
        $fotos = [];
    } else {
        header('Location: area_restrita.php');
        exit;
    }
    $sql->close();
} else {
    header('Location: area_restrita.php');
    exit;
}

$mensagem = null;
$erro = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Validação dos campos
        $modelo = trim($_POST['modelo'] ?? '');
        $marca = trim($_POST['marca'] ?? '');
        $ano = $_POST['ano'] ?? '';
        $cor = trim($_POST['cor'] ?? '');
        $combustivel = trim($_POST['combustivel'] ?? '');
        $quilometragem = $_POST['quilometragem'] ?? '';
        $preco = str_replace(['.', ','], '', $_POST['preco'] ?? '');
        $chassi = trim($_POST['chassi'] ?? '');
        $placa = trim($_POST['placa'] ?? '');
        $descricao = trim($_POST['descricao'] ?? '');

        if (empty($modelo) || empty($marca) || empty($ano) || empty($cor) || empty($combustivel) || empty($quilometragem) || empty($preco)) {
            throw new Exception("Preencha todos os campos obrigatórios");
        }

        if (!is_numeric($preco) || $preco <= 0) {
            throw new Exception("Preço inválido");
        }

        if (!is_numeric($quilometragem) || $quilometragem < 0) {
            throw new Exception("Quilometragem inválida");
        }

        // Atualizar dados do veículo
        $update_sql = $conn->prepare("
            UPDATE tblVeiculo 
            SET vei_modelo = ?, vei_marca = ?, vei_ano = ?, vei_cor = ?, 
                vei_combustivel = ?, vei_quilometragem = ?, vei_preco = ?, 
                vei_chassi = ?, vei_placa = ?, vei_descricao = ?
            WHERE id_veiculo = ? AND id_usuario = ?
        ");
        
        $update_sql->bind_param("ssisssdssii", $modelo, $marca, $ano, $cor, $combustivel, $quilometragem, $preco, $chassi, $placa, $descricao, $carro_id, $_SESSION['id_usuario']);
        
        if ($update_sql->execute()) {
            $mensagem = "Anúncio atualizado com sucesso!";
            
            // Atualizar dados locais
            $carro['vei_modelo'] = $modelo;
            $carro['vei_marca'] = $marca;
            $carro['vei_ano'] = $ano;
            $carro['vei_cor'] = $cor;
            $carro['vei_combustivel'] = $combustivel;
            $carro['vei_quilometragem'] = $quilometragem;
            $carro['vei_preco'] = $preco;
            $carro['vei_chassi'] = $chassi;
            $carro['vei_placa'] = $placa;
            $carro['vei_descricao'] = $descricao;
        } else {
            throw new Exception("Erro ao atualizar anúncio");
        }
        
        $update_sql->close();
        
    } catch (Exception $e) {
        $erro = $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Anúncio - SafeCar</title>
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/vender.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <nav class="navbar">
        <div class="nav-container">
            <button class="login-btn" onclick="window.location.href='area_restrita.php'">
                <i class="fas fa-user"></i>
                <span>Perfil</span>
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
            <li><a href="tabela-fipe.php">Tabela FIPE</a></li>
            <li><a href="sobre.php">Sobre</a></li>
            <li><a href="area_restrita.php">Perfil</a></li>
            <li><a href="logout.php">Sair</a></li>
        </ul>
    </div>

    <div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

    <div class="back-button-container">
        <a href="detalhes-carro.php?id=<?= $carro_id ?>" class="back-button">
            <i class="fas fa-arrow-left"></i>
            Voltar para o Anúncio
        </a>
    </div>

    <section class="sell-section">
        <div class="container">
            <div class="vender-form">
                <h2><i class="fas fa-edit"></i> Editar Anúncio</h2>
                
                <?php if ($mensagem): ?>
                    <div class="message success">
                        <i class="fas fa-check-circle"></i>
                        <?= $mensagem ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($erro): ?>
                    <div class="message error">
                        <i class="fas fa-exclamation-circle"></i>
                        <?= $erro ?>
                    </div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="modelo">Modelo *</label>
                            <input type="text" id="modelo" name="modelo" class="form-control" 
                                   value="<?= htmlspecialchars($carro['vei_modelo']) ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="marca">Marca *</label>
                            <input type="text" id="marca" name="marca" class="form-control" 
                                   value="<?= htmlspecialchars($carro['vei_marca']) ?>" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="ano">Ano *</label>
                            <select id="ano" name="ano" class="form-control" required>
                                <option value="">Selecione o ano</option>
                                <?php for ($ano = date('Y'); $ano >= 1990; $ano--): ?>
                                    <option value="<?= $ano ?>" <?= $carro['vei_ano'] == $ano ? 'selected' : '' ?>><?= $ano ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="cor">Cor *</label>
                            <input type="text" id="cor" name="cor" class="form-control" 
                                   value="<?= htmlspecialchars($carro['vei_cor']) ?>" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="combustivel">Combustível *</label>
                            <select id="combustivel" name="combustivel" class="form-control" required>
                                <option value="">Selecione o combustível</option>
                                <option value="Flex" <?= $carro['vei_combustivel'] === 'Flex' ? 'selected' : '' ?>>Flex</option>
                                <option value="Gasolina" <?= $carro['vei_combustivel'] === 'Gasolina' ? 'selected' : '' ?>>Gasolina</option>
                                <option value="Álcool" <?= $carro['vei_combustivel'] === 'Álcool' ? 'selected' : '' ?>>Álcool</option>
                                <option value="Diesel" <?= $carro['vei_combustivel'] === 'Diesel' ? 'selected' : '' ?>>Diesel</option>
                                <option value="GNV" <?= $carro['vei_combustivel'] === 'GNV' ? 'selected' : '' ?>>GNV</option>
                                <option value="Elétrico" <?= $carro['vei_combustivel'] === 'Elétrico' ? 'selected' : '' ?>>Elétrico</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="quilometragem">Quilometragem *</label>
                            <input type="number" id="quilometragem" name="quilometragem" class="form-control" 
                                   value="<?= $carro['vei_quilometragem'] ?>" required min="0">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="preco">Preço *</label>
                            <input type="text" id="preco" name="preco" class="form-control" 
                                   value="<?= number_format($carro['vei_preco'], 2, ',', '.') ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="chassi">Chassi</label>
                            <input type="text" id="chassi" name="chassi" class="form-control" 
                                   value="<?= htmlspecialchars($carro['vei_chassi']) ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="placa">Placa</label>
                        <input type="text" id="placa" name="placa" class="form-control" 
                               value="<?= htmlspecialchars($carro['vei_placa']) ?>">
                    </div>

                    <div class="form-group">
                        <label for="descricao">Descrição</label>
                        <textarea id="descricao" name="descricao" class="form-control" rows="4" 
                                  placeholder="Descreva o veículo, estado de conservação, histórico, etc."><?= htmlspecialchars($carro['vei_descricao']) ?></textarea>
                    </div>

                    <div class="current-photos">
                        <h3>Fotos Atuais</h3>
                        <div class="photos-grid">
                            <div class="photo-item">
                                <div class="no-image">
                                    <i class="fas fa-car"></i>
                                    <p>Sem fotos</p>
                                </div>
                                <div class="photo-info">
                                    <span>Nenhuma foto cadastrada</span>
                                </div>
                            </div>
                        </div>
                        <p class="photo-note">
                            <i class="fas fa-info-circle"></i>
                            Sistema de fotos será implementado em breve.
                        </p>
                    </div>

                    <button type="submit" class="submit-btn">
                        <i class="fas fa-save"></i>
                        Salvar Alterações
                    </button>
                </form>
            </div>
        </div>
    </section>

    <script src="js/script.js"></script>
    <script>
        // Formatação do preço
        document.getElementById('preco').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value) {
                value = (parseInt(value) / 100).toLocaleString('pt-BR', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
                e.target.value = value;
            }
        });
    </script>
</body>
</html>
