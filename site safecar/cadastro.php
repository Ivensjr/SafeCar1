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

<style>
    /* Reset básico */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body, html {
  font-family: "Inter", sans-serif;
  background-color: #f8f9fa;
  color: #333;
  max-width: 100%;
  overflow-x: hidden;
  min-height: 100vh;
}

/* Navbar */
.navbar {
  background: #271f1f;
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
  position: fixed;
  top: 0; left: 0; right: 0;
  z-index: 1000;
  padding: 0;
}

.nav-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 20px 30px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  min-height: 60px;
  color: #fff;
  width: 100%;
  box-sizing: border-box;
}

.login-btn {
  background: transparent;
  border: 2px solid #e32128;
  color: #e32128;
  padding: 12px 24px;
  border-radius: 25px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
  font-size: 16px;
  display: flex;
  align-items: center;
  gap: 8px;
  white-space: nowrap;
}

.login-btn:hover {
  background: #e32128;
  color: white;
}

.logo {
  display: flex;
  align-items: center;
  justify-content: center;
  height: 68px;
}

.logo img {
  height: 150px;
  width: 150px;
  max-width: 45vw;
  object-fit: contain;
}

.menu-btn {
  background: none;
  border: none;
  cursor: pointer;
  padding: 12px;
  display: flex;
  flex-direction: column;
  gap: 5px;
}

.hamburger {
  width: 28px;
  height: 4px;
  background: #fff;
  border-radius: 2px;
  transition: all 0.3s ease;
}

/* Sidebar */
.sidebar {
  position: fixed;
  top: 0;
  right: -300px;
  width: 300px;
  height: 100vh;
  background: white;
  box-shadow: -5px 0 15px rgba(0,0,0,0.1);
  transition: right 0.3s ease;
  z-index: 1001;
  font-size: 1rem;
}

.sidebar.active {
  right: 0;
}

.sidebar-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 20px;
  border-bottom: 1px solid #eee;
}

.sidebar-header h3 {
  font-size: 1.2rem;
  font-weight: 600;
  color: #333;
}

.close-btn {
  background: none;
  border: none;
  font-size: 24px;
  color: #666;
  cursor: pointer;
  padding: 5px;
}

.sidebar-menu {
  list-style: none;
  padding: 20px 0;
}

.sidebar-menu li {
  margin-bottom: 5px;
}

.sidebar-menu a {
  display: block;
  padding: 15px 20px;
  color: #333;
  text-decoration: none;
  font-weight: 500;
  transition: all 0.3s ease;
}

.sidebar-menu a:hover,
.sidebar-menu a.active {
  background: rgba(227, 33, 40, 0.1);
  color: #e32128;
  border-right: 3px solid #e32128;
}

/* Overlay */
.overlay {
  position: fixed;
  top: 0; left: 0;
  width: 100%;
  height: 100vh;
  background: rgba(0,0,0,0.5);
  z-index: 1000;
  opacity: 0;
  visibility: hidden;
  transition: opacity 0.3s ease;
}

.overlay.active {
  opacity: 1;
  visibility: visible;
}

/* Main Content */
.main-content {
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
  padding: 120px 15px 40px; /* padding top to avoid navbar */
  background-color: #f8f9fa;
}

/* Signup Container */
.signup-container {
  width: 100%;
  max-width: 480px;
  background: white;
  border-radius: 16px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.2);
  padding: 40px 30px;
  box-sizing: border-box;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.signup-container:hover {
  transform: translateY(-5px);
  box-shadow: 0 15px 35px rgba(0,0,0,0.3);
}

.signup-header {
  text-align: center;
  margin-bottom: 30px;
}

.signup-header h1 {
  font-size: 28px;
  font-weight: 700;
  color: #333;
  margin-bottom: 10px;
}

.signup-header p {
  color: #666;
  font-size: 15px;
}

/* Form */
form {
  width: 100%;
}

.form-group {
  margin-bottom: 20px;
}

.form-group label {
  display: block;
  margin-bottom: 8px;
  font-weight: 500;
  color: #333;
  font-size: 14px;
}

.form-control {
  width: 100%;
  padding: 14px 16px;
  border: 2px solid #ddd;
  border-radius: 8px;
  font-family: "Inter", sans-serif;
  font-size: 15px;
  transition: border-color 0.2s ease;
  outline: none;
}

.form-control:focus {
  border-color: #e32128;
  box-shadow: 0 0 0 3px rgba(227, 33, 40, 0.1);
}

/* Terms */
.terms-container {
  display: flex;
  align-items: flex-start;
  gap: 10px;
  margin-bottom: 24px;
  font-size: 14px;
  color: #666;
}

.terms-container input[type="checkbox"] {
  margin-top: 3px;
  accent-color: #e32128;
  cursor: pointer;
}

.terms-container label {
  line-height: 1.4;
  cursor: pointer;
}

.terms-container a {
  color: #e32128;
  text-decoration: none;
  font-weight: 500;
}

.terms-container a:hover {
  text-decoration: underline;
}

/* Buttons */
.signup-button {
  width: 100%;
  padding: 14px;
  background: #e32128;
  color: white;
  border: none;
  border-radius: 8px;
  font-family: "Inter", sans-serif;
  font-size: 16px;
  font-weight: 600;
  cursor: pointer;
  transition: background 0.3s ease, transform 0.2s ease;
  box-shadow: 0 4px 10px rgba(227, 33, 40, 0.2);
  margin-bottom: 20px;
}

.signup-button:hover {
  background: #d01c22;
  transform: translateY(-2px);
  box-shadow: 0 6px 15px rgba(227, 33, 40, 0.3);
}

.signup-button:active {
  transform: translateY(0);
}

/* Error messages */
.error-message {
  background: #fef2f2;
  border: 1px solid #fecaca;
  border-radius: 12px;
  padding: 16px 20px;
  color: #e32128;
  font-weight: 600;
  margin-bottom: 20px;
  text-align: center;
}

.input-error-message {
  color: #e53935;
  font-size: 0.95rem;
  margin-top: 4px;
  margin-bottom: 8px;
  padding-left: 2px;
}

/* Signup link */
.signup-link {
  text-align: center;
  margin-top: 10px;
  font-size: 14px;
  color: #666;
}

.signup-link a {
  color: #e32128;
  text-decoration: none;
  font-weight: 500;
  transition: color 0.2s ease;
}

.signup-link a:hover {
  text-decoration: underline;
}

/* Responsive */

/* Tablets and up */
@media (min-width: 769px) {
  .nav-container {
    padding: 18px 25px;
    min-height: 65px;
  }

  .login-btn {
    font-size: 15px;
    padding: 11px 22px;
  }

  .logo img {
    height: 130px;
    max-width: 230px;
  }
}

/* Mobile devices */
@media (max-width: 768px) {
  .nav-container {
    padding: 15px 18px;
    min-height: 60px;
    font-size: 1.1rem;
    flex-wrap: nowrap;
  }}

  .login-btn {
    font-size: 1rem;
    padding: 10px 20px;
    order: 1;
    flex-shrink: 0;
  }

  .logo {
    order: 2;
    flex: 1;
    height: 70px;
    margin: 0 15px;
  }

  .logo img {
    height: 120px;
    max-width: 220px;
  }

  .menu-btn {
    order: 3;
    flex-shrink: 0;
    padding: 16px;
  }

  .hamburger {
    width: 28px;
    height: 4px
    }
</style>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Cadastro - SafeCar</title>
    <link rel="stylesheet" href="css/cadastro-style.css" />
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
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

<main class="main-content">
    <section class="signup-container">
        <header class="signup-header">
            <h1>Criar conta na <span class="brand-highlight">SafeCar</span></h1>
            <p>Cadastre-se gratuitamente</p>
        </header>

        <?php if ($erro): ?>
            <div class="error-message"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form action="" method="POST" novalidate>
            <div class="form-group">
                <label for="nome">Nome Completo:</label>
                <input id="nome" type="text" class="form-control" name="nome" value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>" required />
            </div>

            <div class="form-group">
                <label for="telefone">Telefone:</label>
                <input id="telefone" type="tel" class="form-control" name="telefone" value="<?= htmlspecialchars($_POST['telefone'] ?? '') ?>" required />
            </div>

            <div class="form-group">
                <label for="email">E-mail:</label>
                <input id="email" type="email" class="form-control" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required />
                <?php if ($erro_email): ?>
                    <div class="input-error-message"><?= htmlspecialchars($erro_email) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="senha">Senha:</label>
                <input id="senha" type="password" class="form-control" name="senha" required />
            </div>

            <div class="form-group">
                <label for="cpf">CPF:</label>
                <input id="cpf" type="text" class="form-control" name="cpf" value="<?= htmlspecialchars($_POST['cpf'] ?? '') ?>" />
                <?php if ($erro_cpf): ?>
                    <div class="input-error-message"><?= htmlspecialchars($erro_cpf) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="nascimento">Data de Nascimento:</label>
                <input id="nascimento" type="date" class="form-control" name="nascimento" value="<?= htmlspecialchars($_POST['nascimento'] ?? '') ?>" />
            </div>

            <div class="terms-container">
                <input type="checkbox" id="termos" name="termos" required <?= isset($_POST['termos']) ? 'checked' : '' ?> />
                <label for="termos">Aceito os <a href="termos.php" target="_blank">Termos de Uso</a></label>
            </div>

            <button type="submit" class="signup-button">Criar Conta</button>
        </form>

        <div class="signup-link">
            <p>Já tem uma conta? <a href="login.php">Faça login</a></p>
        </div>
    </section>


</main>

<script>
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');

    function toggleSidebar() {
        sidebar.classList.toggle('active');
        overlay.classList.toggle('active');
    }
</script>
</body>
</html>