<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit;
}
include('conexao.php');

$id_usuario = $_SESSION['id_usuario'];
$mensagem = "";

// Busca dados atuais
$sql = $conn->prepare("SELECT usu_nome, usu_email, usu_telefone, usu_cpf, usu_nascimento FROM tbl_usuario WHERE id_usuario = ?");
$sql->bind_param("i", $id_usuario);
$sql->execute();
$sql->bind_result($nome, $email, $telefone, $cpf, $nascimento);
$sql->fetch();
$sql->close();

// Atualiza dados se enviado via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $novo_nome = trim($_POST['nome']);
    $novo_telefone = trim($_POST['telefone']);
    $novo_nascimento = $_POST['nascimento'];

    // Upload da foto
    $foto_nome = null;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $foto_nome = 'user_' . $id_usuario . '_' . time() . '.' . $ext;
        move_uploaded_file($_FILES['foto']['tmp_name'], 'img/' . $foto_nome);
    }

    // Atualiza no banco
    if ($foto_nome) {
        $sql = $conn->prepare("UPDATE tbl_usuario SET usu_nome=?, usu_telefone=?, usu_nascimento=?, usu_foto=? WHERE id_usuario=?");
        $sql->bind_param("ssssi", $novo_nome, $novo_telefone, $novo_nascimento, $foto_nome, $id_usuario);
    } else {
        $sql = $conn->prepare("UPDATE tbl_usuario SET usu_nome=?, usu_telefone=?, usu_nascimento=? WHERE id_usuario=?");
        $sql->bind_param("sssi", $novo_nome, $novo_telefone, $novo_nascimento, $id_usuario);
    }
    if ($sql->execute()) {
        header("Location: area_restrita.php?sucesso=1");
        exit;
    } else {
        $mensagem = "Erro ao atualizar perfil.";
    }
    $sql->close();
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Perfil</title>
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
            font-size: 1.6rem;
            margin-bottom: 18px;
        }
        .form-group {
            margin-bottom: 18px;
        }
        .form-group label {
            font-weight: 600;
            color: #b71c1c;
            display: block;
            margin-bottom: 2px;
        }
        .form-control {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 1rem;
        }
        .perfil-actions {
            display: flex;
            gap: 12px;
        }
        .perfil-actions a, .perfil-actions button {
            background: #b71c1c;
            color: #fff;
            padding: 10px 22px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 500;
            border: none;
            cursor: pointer;
            transition: background 0.2s;
        }
        .perfil-actions a:hover, .perfil-actions button:hover {
            background: #d32f2f;
        }
        .input-error-message {
            color: #e53935;
            font-size: 0.95rem;
            margin-bottom: 12px;
            padding-left: 2px;
        }
    </style>
</head>
<body>
    <div class="perfil-container">
        <h1>Editar Perfil</h1>
        <?php if ($mensagem): ?>
            <div class="input-error-message"><?= htmlspecialchars($mensagem) ?></div>
        <?php endif; ?>
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="nome">Nome completo:</label>
                <input type="text" id="nome" name="nome" class="form-control" value="<?= htmlspecialchars($nome) ?>" required>
            </div>
            <div class="form-group">
                <label for="telefone">Telefone:</label>
                <input type="text" id="telefone" name="telefone" class="form-control" value="<?= htmlspecialchars($telefone) ?>">
            </div>
            <div class="form-group">
                <label for="nascimento">Data de nascimento:</label>
                <input type="date" id="nascimento" name="nascimento" class="form-control" value="<?= htmlspecialchars($nascimento) ?>">
            </div>
            <div class="form-group">
                <label>E-mail:</label>
                <input type="email" class="form-control" value="<?= htmlspecialchars($email) ?>" disabled>
            </div>
            <div class="form-group">
                <label>CPF:</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($cpf) ?>" disabled>
            </div>
            <div class="form-group">
                <label for="foto">Foto de perfil:</label>
                <input type="file" id="foto" name="foto" accept="image/*" class="form-control">
            </div>
            <div class="perfil-actions">
                <button type="submit">Salvar</button>
                <a href="area_restrita.php">Cancelar</a>
            </div>
        </form>
    </div>
    <?php if (isset($_GET['sucesso'])): ?>
        <div style="background:#e8f5e9; color:#388e3c; padding:10px 16px; border-radius:6px; margin-bottom:18px; text-align:center;">
            Perfil atualizado com sucesso!
        </div>
    <?php endif; ?>
</body>
</html>