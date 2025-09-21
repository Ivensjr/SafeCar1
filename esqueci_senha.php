<?php
define('TOKEN_EXPIRACAO', '+1 hour');
$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include("conexao.php");
    include_once("enviar_email.php");

    $email = $_POST["email"] ?? "";

    // Cria logs se não existir
    if (!is_dir('logs')) mkdir('logs', 0777, true);
    file_put_contents('logs/redefinicao.log', date('Y-m-d H:i:s') . " - Tentativa de $email\n", FILE_APPEND);

    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $sql = $conn->prepare("SELECT id_usuario FROM tbl_usuario WHERE usu_email = ? LIMIT 1");
        $sql->bind_param("s", $email);
        $sql->execute();
        $sql->store_result();

        if ($sql->num_rows > 0) {
            $token = bin2hex(random_bytes(32));
            $expira = date("Y-m-d H:i:s", strtotime(TOKEN_EXPIRACAO));

            $sql2 = $conn->prepare("UPDATE tbl_usuario SET reset_token=?, reset_expira=? WHERE usu_email=?");
            $sql2->bind_param("sss", $token, $expira, $email);
            $sql2->execute();

            // Link dinâmico: se subir online, troque $dominio
            $dominio = "http://localhost/site%20safecar"; 
            $link = "$dominio/redefinir_senha.php?token=$token";

            enviarEmailRedefinicao($email, $link);
        }

        $mensagem = "Se o e-mail estiver cadastrado, você receberá um link para redefinir sua senha.";
        $sql->close();
        $conn->close();
    } else {
        $mensagem = "Digite um e-mail válido.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Esqueci minha senha</title>
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
<div class="main-content">
    <div class="login-container">
        <h2>Recuperar senha</h2>
        <form method="POST">
            <div class="form-group">
                <label for="email">Digite seu e-mail cadastrado:</label>
                <input type="email" name="email" id="email" class="form-control" required>
            </div>
            <button type="submit" class="signup-button">Enviar link de redefinição</button>
        </form>
        <?php if ($mensagem): ?>
            <div class="input-error-message"><?= htmlspecialchars($mensagem) ?></div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
