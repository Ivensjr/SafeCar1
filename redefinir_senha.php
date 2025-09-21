<?php
include("conexao.php");

$token = $_GET['token'] ?? '';
$mensagem = '';

if ($token) {
    $sql = $conn->prepare("SELECT id_usuario, reset_expira FROM tbl_usuario WHERE reset_token=? LIMIT 1");
    $sql->bind_param("s", $token);
    $sql->execute();
    $sql->store_result();
    $sql->bind_result($id_usuario, $reset_expira);
    $sql->fetch();

    if ($sql->num_rows > 0 && strtotime($reset_expira) > time()) {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $nova_senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

            $sql2 = $conn->prepare("UPDATE tbl_usuario SET usu_senha=?, reset_token=NULL, reset_expira=NULL WHERE id_usuario=?");
            $sql2->bind_param("si", $nova_senha, $id_usuario);
            $sql2->execute();

            $mensagem = "Senha redefinida com sucesso! Você já pode fazer login.";
        }
    } else {
        $mensagem = "Token inválido ou expirado.";
    }
} else {
    $mensagem = "Token não fornecido.";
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
            <div class="input-error-message"><?= htmlspecialchars($mensagem) ?></div>
        <?php endif; ?>

        <?php if ($token && (!isset($_POST['senha']) || empty($mensagem) || $mensagem === "Token inválido ou expirado.")): ?>
            <form method="POST">
                <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
                <div class="form-group">
                    <label for="senha">Nova senha:</label>
                    <input type="password" name="senha" id="senha" class="form-control" required>
                </div>
                <button type="submit" class="signup-button">Salvar nova senha</button>
            </form>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
