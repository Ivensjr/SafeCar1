<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vender Veículo - SafeCar</title>
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/vender.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
 
    <nav class="navbar">
        <div class="nav-container">
            <button class="login-btn" onclick="window.location.href='<?=
    isset($_SESSION['id_usuario']) ? 'area_restrita.php' : 'login.php'
?>'">
    <i class="fas fa-user"></i>
    <span><?= isset($_SESSION['id_usuario']) ? 'Perfil' : 'Entrar' ?></span>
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
            <li><a href="vender.php" class="active">Vender</a></li>
            <li><a href="tabela-fipe.php">Tabela FIPE</a></li>
            <li><a href="sobre.php">Sobre</a></li>
            <li><a href="cadastro.php">Cadastrar</a></li>
        </ul>
    </div>

    <div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

    <section class="page-header-sell">
        <div class="container">
            <h1>Venda seu veículo na <span class="brand-highlight">SafeCar</span></h1>
            <p>Anuncie seu carro ou moto para milhões de compradores</p>
        </div>
    </section>

    <section class="sell-section">
        <div class="container">
            <div class="sell-content">
                <div class="sell-image">
                    <img src="img/vender.png" alt="Vender Carro">
                </div>
                <div class="sell-info">
                    <?php if (isset($_SESSION['id_usuario'])): ?>
                        <h2>Anuncie seu veículo</h2>
                        <p>Preencha o formulário abaixo para anunciar seu carro ou moto.</p>
                        <form action="anunciar.php" method="POST" enctype="multipart/form-data">
                            <div class="form-group">
                                <label for="marca">Marca:</label>
                                <select id="marca" name="marca" class="form-control" required>
                                    <option value="">Selecione a marca</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="modelo">Modelo:</label>
                                <select id="modelo" name="modelo" class="form-control" required>
    <option value="">Selecione o modelo</option>
</select>
                            </div>
                            <div class="form-group">
                                <label for="ano">Ano:</label>
                                <select id="ano" name="ano" class="form-control" required disabled>
                                    <option value="">Selecione o ano</option>
                                </select>
                            </div>
                            <!-- Os demais campos só aparecem após modelo ser escolhido -->
                            <div id="restante-formulario" style="display:none;">
                                <div class="form-group">
                                    <label for="titulo">Título do anúncio:</label>
                                    <input type="text" id="titulo" name="titulo" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label>Fotos do veículo <span style="color:#b71c1c;">*</span></label>
                                    <div style="display: flex; flex-wrap: wrap; gap: 12px;">
                                        <div>
                                            <label for="foto_frente">Frente:</label>
                                            <input type="file" id="foto_frente" name="foto_frente" class="form-control" accept="image/*" capture="environment" required>
                                        </div>
                                        <div>
                                            <label for="foto_lateral_esq">Lateral esquerda:</label>
                                            <input type="file" id="foto_lateral_esq" name="foto_lateral_esq" class="form-control" accept="image/*" capture="environment" required>
                                        </div>
                                        <div>
                                            <label for="foto_traseira">Traseira:</label>
                                            <input type="file" id="foto_traseira" name="foto_traseira" class="form-control" accept="image/*" capture="environment" required>
                                        </div>
                                        <div>
                                            <label for="foto_lateral_dir">Lateral direita:</label>
                                            <input type="file" id="foto_lateral_dir" name="foto_lateral_dir" class="form-control" accept="image/*" capture="environment" required>
                                        </div>
                                        <div>
                                            <label for="foto_diagonal">Diagonal (farol esquerdo):</label>
                                            <input type="file" id="foto_diagonal" name="foto_diagonal" class="form-control" accept="image/*" capture="environment" required>
                                        </div>
                                    </div>
                                    <small style="color:#888;">Envie uma foto para cada ângulo solicitado.</small>
                                </div>
                                <div class="form-group">
                                    <label for="preco">Preço:</label>
                                    <input type="text" id="preco" name="preco" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label for="descricao">Descrição:</label>
                                    <textarea id="descricao" name="descricao" class="form-control" rows="4" required></textarea>
                                </div>
                                <button type="submit" class="btn-primary">Anunciar</button>
                            </div>
                        </form>
                    <?php else: ?>
                        <h2>Para vender seu veículo, você precisa estar logado</h2>
                        <p>Faça login ou cadastre-se para anunciar seu carro ou moto de forma segura e alcançar milhares de compradores interessados.</p>
                        <div class="sell-benefits">
                            <div class="benefit-item">
                                <i class="fas fa-users"></i>
                                <span>Milhares de compradores</span>
                            </div>
                            <div class="benefit-item">
                                <i class="fas fa-shield-alt"></i>
                                <span>Transações seguras</span>
                            </div>
                            <div class="benefit-item">
                                <i class="fas fa-chart-line"></i>
                                <span>Melhor preço de mercado</span>
                            </div>
                        </div>
                        <div class="sell-actions">
                            <a href="login.php" class="btn-primary">
                                <i class="fas fa-sign-in-alt"></i>
                                Fazer Login
                            </a>
                            <a href="cadastro.php" class="btn-secondary">
                                <i class="fas fa-user-plus"></i>
                                Criar Conta
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Updated footer with dark theme and red accents -->
   <footer class="modern-footer">
        <div class="footer-main">
            <div class="footer-container">
                <div class="footer-grid">
                    <div class="footer-col">
                        <h4>Comprar</h4>
                        <ul>
                            <li><a href="comprar.php">Carros novos</a></li>
                            <li><a href="comprar.php">Carros usados</a></li>
                            <li><a href="tabela-fipe.php">Tabela FIPE</a></li>
                        </ul>
                    </div>

                    <div class="footer-col">
                        <h4>Vender</h4>
                        <ul>
                            <li><a href="vender.php">Anunciar grátis</a></li>
                            <li><a href="vender.php#avaliacao">Avaliar carro</a></li>
                            <li><a href="vender.php#dicas">Dicas de venda</a></li>
                        </ul>
                    </div>

                    <div class="footer-col">
                        <h4>Ajuda</h4>
                        <ul>
                            <li><a href="sobre.php#contato">Contato</a></li>
                            <li><a href="sobre.php#faq">FAQ</a></li>
                            <li><a href="sobre.php">Sobre nós</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="footer-container">
                <div class="footer-bottom-content">
                    <div class="footer-logo">
                        <img src="img/logo.png" alt="SafeCar" style="max-width:120px;">
                    </div>
                    <p>&copy; 2025 SafeCar. Todos os direitos reservados.</p>
                </div>
            </div>
        </div>
    </footer>


    <script src="js/script.js"></script>
    <script>
document.addEventListener("DOMContentLoaded", function() {
  // Carregar marcas
  fetch("https://parallelum.com.br/fipe/api/v1/carros/marcas")
    .then(res => res.json())
    .then(marcas => {
      const selectMarca = document.getElementById("marca");
      marcas.forEach(marca => {
        const opt = document.createElement("option");
        opt.value = marca.codigo;
        opt.textContent = marca.nome;
        selectMarca.appendChild(opt);
      });
    })
    .catch(err => console.error("Erro ao carregar marcas:", err));

  // Carregar modelos ao selecionar marca
  document.getElementById('marca').addEventListener('change', function() {
    const marcaId = this.value;
    const selectModelo = document.getElementById('modelo');
    selectModelo.innerHTML = '<option value="">Selecione o modelo</option>';
    document.getElementById('ano').innerHTML = '<option value="">Selecione o ano</option>';
    document.getElementById('ano').disabled = true;

    if (marcaId) {
      fetch(`https://parallelum.com.br/fipe/api/v1/carros/marcas/${marcaId}/modelos`)
        .then(res => res.json())
        .then(data => {
          data.modelos.forEach(modelo => {
            const opt = document.createElement('option');
            opt.value = modelo.codigo;
            opt.textContent = modelo.nome;
            selectModelo.appendChild(opt);
          });
        });
    }
  });

  // Carregar anos ao selecionar modelo
  document.getElementById('modelo').addEventListener('change', function() {
    const marcaId = document.getElementById('marca').value;
    const modeloId = this.value;
    const selectAno = document.getElementById('ano');
    selectAno.innerHTML = '<option value="">Selecione o ano</option>';
    selectAno.disabled = true;

    if (marcaId && modeloId) {
      fetch(`https://parallelum.com.br/fipe/api/v1/carros/marcas/${marcaId}/modelos/${modeloId}/anos`)
        .then(res => res.json())
        .then(anos => {
          anos.forEach(ano => {
            const opt = document.createElement('option');
            opt.value = ano.codigo;
            opt.textContent = ano.nome;
            selectAno.appendChild(opt);
          });
          selectAno.disabled = false;
        });
    }

    // Mostrar o restante do formulário só após escolher modelo
    const restante = document.getElementById('restante-formulario');
    if (this.value) {
      restante.style.display = 'block';
    } else {
      restante.style.display = 'none';
    }
  });
});
</script>
</body>
</html>

<style>
/* Banner cinza escuro só para vender.php */
.page-header {
    background: #23272b;
    color: #fff;
    padding: 48px 0 32px 0;
    text-align: center;
}

.page-header .brand-highlight {
    color: #b71c1c;
}
</style>
