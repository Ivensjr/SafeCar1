<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit;
}
?>
<?php
include('conexao.php');

// Busca dados completos do usuário
$id_usuario = $_SESSION['id_usuario'];
$sql = $conn->prepare("SELECT usu_nome, usu_email, usu_telefone, usu_cpf, usu_nascimento, usu_foto FROM tbl_usuario WHERE id_usuario = ?");
$sql->bind_param("i", $id_usuario);
$sql->execute();
$sql->bind_result($nome, $email, $telefone, $cpf, $nascimento, $foto);
$sql->fetch();
$sql->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Perfil do Usuário</title>
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/login.css">
    <style>
        .perfil-container {
            max-width: 420px;
            margin: 40px auto;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            padding: 32px 28px;
        }
        .perfil-container h1 {
            font-size: 2rem;
            margin-bottom: 18px;
        }
        .perfil-info {
            margin-bottom: 24px;
        }
        .perfil-info label {
            font-weight: 600;
            color: #b71c1c;
            display: block;
            margin-bottom: 2px;
        }
        .perfil-info span {
            display: block;
            margin-bottom: 10px;
            color: #222;
        }
        .perfil-actions {
            display: flex;
            gap: 12px;
        }
        .perfil-actions a {
            background: #b71c1c;
            color: #fff;
            padding: 10px 22px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 500;
            transition: background 0.2s;
        }
        .perfil-actions a:hover {
            background: #d32f2f;
        }
        .btn-anunciar {
            display: inline-block;
            background: #4caf50;
            color: #fff;
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 500;
            text-align: center;
            margin-top: 16px;
            transition: background 0.2s;
        }
        .btn-anunciar:hover {
            background: #45a049;
        }
    </style>
</head>
<body>
    <nav style="max-width:420px; margin:24px auto 0 auto;">
        <a href="index.php" style="color:#b71c1c; text-decoration:none; font-weight:500;">&larr; Voltar para o início</a>
    </nav>
    <div class="perfil-container">
        <?php if (isset($_GET['sucesso'])): ?>
            <div style="background:#e8f5e9; color:#388e3c; padding:10px 16px; border-radius:6px; margin-bottom:18px; text-align:center;">
                Perfil atualizado com sucesso!
            </div>
        <?php endif; ?>
        <div style="display:flex; justify-content:center; margin-bottom:18px;">
            <img src="<?= $foto ? 'img/' . htmlspecialchars($foto) : 'img/user-default.png' ?>" alt="Foto de perfil" style="width:90px; height:90px; border-radius:50%; object-fit:cover; border:3px solid #b71c1c;">
        </div>
        <h1>Olá, <?php echo htmlspecialchars($nome); ?>!</h1>
        <div class="perfil-info">
            <label>Nome completo:</label>
            <span><?php echo htmlspecialchars($nome); ?></span>
            <label>E-mail:</label>
            <span><?php echo htmlspecialchars($email); ?></span>
            <label>Telefone:</label>
            <span><?php echo htmlspecialchars($telefone); ?></span>
            <label>CPF:</label>
            <span><?php echo htmlspecialchars($cpf); ?></span>
            <label>Data de nascimento:</label>
            <span><?php echo htmlspecialchars(date('d/m/Y', strtotime($nascimento))); ?></span>
        </div>
        <div class="perfil-actions">
            <a href="editar_perfil.php">Editar perfil</a>
            <a href="logout.php">Sair</a>
        </div>
        <?php if (isset($_SESSION['id_usuario'])): ?>
            <!-- Exemplo: botão para anunciar -->
            <a href="anunciar.php" class="btn-anunciar">Anunciar carro</a>
        <?php else: ?>
            <a href="login.php" class="btn-anunciar">Faça login para anunciar</a>
        <?php endif; ?>
    </div>
    <?php if (isset($_SESSION['usuario_nome'])): ?>
        <span>Bem-vindo, <?= htmlspecialchars($_SESSION['usuario_nome']) ?>!</span>
    <?php endif; ?>
</body>
</html>
