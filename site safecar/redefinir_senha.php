<?php

include("conexao.php");
$token = $_GET['token'] ?? '';
$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $token = $_POST['token'] ?? '';
    $nova_senha = $_POST['senha'] ?? '';
    if ($token && $nova_senha) {
        $sql = $conn->prepare("SELECT id_usuario FROM tbl_usuario WHERE reset_token=? AND reset_expira > NOW() LIMIT 1");
        $sql->bind_param("s", $token);
        $sql->execute();
        $sql->store_result();
        if ($sql->num_rows > 0) {
            $senha_hash = password_hash($nova_senha, PASSWORD_DEFAULT);
            $sql2 = $conn->prepare("UPDATE tbl_usuario SET usu_senha=?, reset_token=NULL, reset_expira=NULL WHERE reset_token=?");
            $sql2->bind_param("ss", $senha_hash, $token);
            $sql2->execute();
            $mensagem = "Senha redefinida com sucesso! <a href='login.php'>Faça login</a>";
        } else {
            $mensagem = "Token inválido ou expirado.";
        }
        $sql->close();
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Redefinir senha</title>
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
<div class="main-content">
    <div class="login-container">
        <h2>Redefinir senha</h2>
        <?php if ($mensagem): ?>
            <div class="input-error-message"><?= $mensagem ?></div>
        <?php elseif ($token): ?>
        <form method="POST">
            <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
            <div class="form-group">
                <label for="senha">Nova senha:</label>
                <input type="password" name="senha" id="senha" class="form-control" required>
            </div>
            <button type="submit" class="signup-button">Salvar nova senha</button>
        </form>
        <?php else: ?>
            <div class="input-error-message">Token inválido.</div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>