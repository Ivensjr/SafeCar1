<?php
session_start();
include("conexao.php"); // conexão com o banco

$erro = "";

// Só processa se for POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $senha = $_POST["senha"];

    if (!empty($email) && !empty($senha)) {
        // Consulta segura usando prepared statement
        $sql = $conn->prepare("SELECT id_usuario, usu_nome, usu_senha FROM tbl_usuario WHERE usu_email = ? LIMIT 1");
        $sql->bind_param("s", $email);
        $sql->execute();
        $resultado = $sql->get_result();

        if ($resultado && $resultado->num_rows > 0) {
            $usuario = $resultado->fetch_assoc();

            // Remove espaços extras do hash, se houver
            $hash = trim($usuario['usu_senha']);

            // Verifica a senha
            if (password_verify($senha, $hash)) {
                // Login OK
                $_SESSION["id_usuario"] = $usuario["id_usuario"];
                $_SESSION["usuario_nome"] = $usuario["usu_nome"];

                header("Location: area_restrita.php");
                exit;
            } else {
                $erro = "⚠️ Senha incorreta!";
            }
        } else {
            $erro = "⚠️ Usuário não encontrado!";
        }

        $sql->close();
    } else {
        $erro = "Preencha todos os campos!";
    }

    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SafeCar</title>
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/login.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
 
    <nav class="navbar">
        <div class="nav-container">
            <button class="login-btn" onclick="window.location.href='cadastro.php'">
                <i class="fas fa-user-plus"></i>
                <span>Cadastrar</span>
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
            <li><a href="cadastro.php">Cadastrar</a></li>
        </ul>
    </div>

    <div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

    <div class="back-button-container">
        <a href="index.php" class="back-button">
            <i class="fas fa-arrow-left"></i>
            Voltar
        </a>
    </div>

    <div class="main-content">
        <div class="login-container">
            <div class="login-header">
                <h1>Entrar na <span class="brand-highlight">SafeCar</span></h1>
                <p>Acesse sua conta</p>
            </div>

            <form action="" method="POST">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" class="form-control" placeholder="seuemail@example.com" required />
                </div>
                <div class="form-group">
                    <label for="senha">Senha</label>
                    <div class="password-container">
                        <input type="password" name="senha" id="senha" class="form-control" placeholder="********" required />
                        <button type="button" class="password-toggle" id="togglePassword">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
                
                <?php if (!empty($erro)) { ?>
                    <div class="erro-msg" style="color:red; margin-bottom:10px;">
                        <?= $erro ?>
                    </div>
                <?php } ?>

                <div class="form-footer">
                    <div class="remember-me">
                        <input type="checkbox" id="remember-me" />
                        <label for="remember-me">Lembrar de mim</label>
                    </div>
                    <a href="esqueci_senha.php" class="forgot-password-link">Esqueci minha senha</a>
                </div>
                <button type="submit" class="login-button">Entrar</button>
            </form>

            <div class="signup-link">
                <p>Não tem uma conta? <a href="cadastro.php">Cadastre-se</a></p>
            </div>
        </div>
    </div>

    <footer class="modern-footer">
        <!-- Footer conforme seu código -->
    </footer>

    <script src="js/script.js"></script>
    <script src="js/login.js"></script>
</body>
</html>
