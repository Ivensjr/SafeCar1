<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require 'conexao.php';

$carro_id = $_GET['id'] ?? null;
$carro = null;
$usuario = null;

if ($carro_id) {
    // Buscar dados do carro
    $sql = $conn->prepare("
        SELECT v.*, u.usu_nome, u.usu_telefone, u.usu_email 
        FROM tblVeiculo v 
        JOIN tbl_usuario u ON v.veiUsuario_id = u.id_usuario 
        WHERE v.id = ?
    ");
    $sql->bind_param("i", $carro_id);
    $sql->execute();
    $resultado = $sql->get_result();
    
    if ($resultado->num_rows > 0) {
        $carro = $resultado->fetch_assoc();
        
        // Buscar fotos do carro
        $fotos_sql = $conn->prepare("SELECT * FROM tblFotos_veiculos WHERE fotVeiculo_id = ? ORDER BY id");
        $fotos_sql->bind_param("i", $carro_id);
        $fotos_sql->execute();
        $fotos_resultado = $fotos_sql->get_result();
        $fotos = $fotos_resultado->fetch_all(MYSQLI_ASSOC);
    }
    $sql->close();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $carro ? $carro['vei_modelo'] . ' ' . $carro['vei_ano'] : 'Carro não encontrado' ?> - SafeCar</title>
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/detalhes-carro.css">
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
            <li><a href="cadastro.php">Cadastrar</a></li>
        </ul>
    </div>

    <div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

    <?php if ($carro): ?>
    <div class="back-button-container">
        <a href="comprar.php" class="back-button">
            <i class="fas fa-arrow-left"></i>
            Voltar para Comprar
        </a>
    </div>

    <div class="car-details-container">
        <div class="car-gallery">
            <div class="main-image">
                <?php if (!empty($fotos)): ?>
                    <img src="<?= $fotos[0]['fotUrl_foto'] ?>" alt="<?= $carro['veiModelo_nome'] ?>" id="mainImage">
                <?php else: ?>
                    <div class="no-image">
                        <i class="fas fa-car"></i>
                        <p>Sem imagem disponível</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <?php if (count($fotos) > 1): ?>
            <div class="thumbnail-gallery">
                <?php foreach ($fotos as $index => $foto): ?>
                    <img src="<?= $foto['fotUrl_foto'] ?>" alt="Foto <?= $index + 1 ?>" 
                         class="thumbnail <?= $index === 0 ? 'active' : '' ?>" 
                         onclick="changeMainImage('<?= $foto['fotUrl_foto'] ?>', this)">
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <div class="car-info">
            <div class="car-header">
                <h1><?= htmlspecialchars($carro['veiModelo_nome']) ?> <?= $carro['veiAno'] ?></h1>
                <div class="car-price">R$ <?= number_format($carro['veiPreco'], 2, ',', '.') ?></div>
            </div>

            <div class="car-specs">
                <div class="spec-item">
                    <i class="fas fa-calendar"></i>
                    <span>Ano: <?= $carro['veiAno'] ?></span>
                </div>
                <div class="spec-item">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Quilometragem: <?= number_format($carro['veiQuilometragem'], 0, ',', '.') ?> km</span>
                </div>
                <div class="spec-item">
                    <i class="fas fa-tag"></i>
                    <span>Título: <?= htmlspecialchars($carro['veiTitulo']) ?></span>
                </div>
            </div>

            <?php if ($carro['veiDescricao']): ?>
            <div class="car-description">
                <h3>Descrição</h3>
                <p><?= nl2br(htmlspecialchars($carro['veiDescricao'])) ?></p>
            </div>
            <?php endif; ?>

            <div class="seller-info">
                <h3>Informações do Vendedor</h3>
                <div class="seller-details">
                    <div class="seller-item">
                        <i class="fas fa-user"></i>
                        <span><?= htmlspecialchars($carro['usu_nome']) ?></span>
                    </div>
                    <div class="seller-item">
                        <i class="fas fa-phone"></i>
                        <span><?= htmlspecialchars($carro['usu_telefone']) ?></span>
                    </div>
                    <div class="seller-item">
                        <i class="fas fa-envelope"></i>
                        <span><?= htmlspecialchars($carro['usu_email']) ?></span>
                    </div>
                </div>
            </div>

            <div class="action-buttons">
                <button class="contact-btn" onclick="contactSeller()">
                    <i class="fas fa-phone"></i>
                    Entrar em Contato
                </button>
                
                <?php if (isset($_SESSION['id_usuario']) && $_SESSION['id_usuario'] == $carro['veiUsuario_id']): ?>
                <div class="owner-actions">
                    <a href="editar-anuncio.php?id=<?= $carro['id'] ?>" class="edit-btn">
                        <i class="fas fa-edit"></i>
                        Editar Anúncio
                    </a>
                    <button class="delete-btn" onclick="deleteAnnouncement(<?= $carro['id'] ?>)">
                        <i class="fas fa-trash"></i>
                        Excluir Anúncio
                    </button>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php else: ?>
    <div class="error-container">
        <div class="error-content">
            <i class="fas fa-exclamation-triangle"></i>
            <h2>Carro não encontrado</h2>
            <p>O carro que você está procurando não existe ou foi removido.</p>
            <a href="comprar.php" class="back-to-cars">Voltar para Comprar</a>
        </div>
    </div>
    <?php endif; ?>

    <script src="js/script.js"></script>
    <script>
        function changeMainImage(src, element) {
            document.getElementById('mainImage').src = src;
            
            // Remove active class from all thumbnails
            document.querySelectorAll('.thumbnail').forEach(thumb => {
                thumb.classList.remove('active');
            });
            
            // Add active class to clicked thumbnail
            element.classList.add('active');
        }

        function contactSeller() {
            alert('Funcionalidade de contato será implementada em breve!');
        }

        function deleteAnnouncement(carId) {
            if (confirm('Tem certeza que deseja excluir este anúncio? Esta ação não pode ser desfeita.')) {
                fetch('excluir-anuncio.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ id: carId })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Anúncio excluído com sucesso!');
                        window.location.href = 'area_restrita.php';
                    } else {
                        alert('Erro ao excluir anúncio: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Erro ao excluir anúncio');
                });
            }
        }
    </script>
</body>
</html>
