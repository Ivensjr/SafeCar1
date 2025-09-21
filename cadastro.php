<?php
include('conexao.php');

$erro = "";
$erro_email = "";
$erro_cpf = "";

// Verificar se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome       = $_POST['nome'] ?? '';
    $email      = $_POST['email'] ?? '';
    $telefone   = $_POST['telefone'] ?? '';
    $senha      = $_POST['senha'] ?? '';
    $cpf        = $_POST['cpf'] ?? '';
    $nascimento = $_POST['nascimento'] ?? '';

    // Validação básica
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro_email = "E-mail inválido!";
        $erro = $erro_email;
    } else {
        // Verifica se e-mail ou CPF já estão cadastrados
        $sql = $conn->prepare("SELECT usu_email, usu_cpf FROM tbl_usuario WHERE usu_email = ? OR usu_cpf = ? LIMIT 1");
        $sql->bind_param("ss", $email, $cpf);
        $sql->execute();
        $sql->store_result();

        if ($sql->num_rows > 0) {
            // Descobre qual campo está duplicado
            $sql->bind_result($email_db, $cpf_db);
            $sql->fetch();
            if ($email_db === $email) {
                $erro_email = "E-mail já cadastrado!";
            }
            if ($cpf_db === $cpf && !empty($cpf)) {
                $erro_cpf = "CPF já cadastrado!";
            }
            $erro = $erro_email ?: $erro_cpf;
        } else {
            // Hash da senha
            $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

            // Inserção no banco
            $sql_insert = $conn->prepare("INSERT INTO tbl_usuario 
                (usu_nome, usu_cpf, usu_email, usu_telefone, usu_nascimento, usu_senha) 
                VALUES (?, ?, ?, ?, ?, ?)");
            
            $sql_insert->bind_param("ssssss", $nome, $cpf, $email, $telefone, $nascimento, $senha_hash);

            if ($sql_insert->execute()) {
                header("Location: login.php?sucesso=1");
                exit;
            } else {
                $erro = "Erro ao cadastrar: " . $sql_insert->error;
            }
            $sql_insert->close();
        }
        $sql->close();
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastro - SafeCar</title>
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
<div class="main-content">
    <div class="login-container">
        <div class="login-header">
            <h1>Criar conta na <span class="brand-highlight">SafeCar</span></h1>
            <p>Cadastre-se gratuitamente</p>
        </div>

        <?php if ($erro): ?>
            <div class="error-message"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="form-group">
                <label>Nome Completo:</label>
                <input type="text" class="form-control" name="nome" value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label>Telefone:</label>
                <input type="text" class="form-control" name="telefone" value="<?= htmlspecialchars($_POST['telefone'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label>E-mail:</label>
                <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                <?php if ($erro_email): ?>
                    <div class="input-error-message"><?= htmlspecialchars($erro_email) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label>Senha:</label>
                <input type="password" class="form-control" name="senha" required>
            </div>

            <div class="form-group">
                <label>CPF:</label>
                <input type="text" class="form-control" name="cpf" value="<?= htmlspecialchars($_POST['cpf'] ?? '') ?>">
                <?php if ($erro_cpf): ?>
                    <div class="input-error-message"><?= htmlspecialchars($erro_cpf) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label>Data de Nascimento:</label>
                <input type="date" class="form-control" name="nascimento" value="<?= htmlspecialchars($_POST['nascimento'] ?? '') ?>">
            </div>

            <div class="terms-container">
                <input type="checkbox" name="termos" required>
                <label>Aceito os Termos de Uso</label>
            </div>

            <button type="submit" class="signup-button">Criar Conta</button>
        </form>

        <div>
            <p>Já tem uma conta? <a href="login.php">Faça login</a></p>
        </div>
    </div>
</div>
</body>
</html>
