<?php
if (session_status() === PHP_SESSION_NONE)
    session_start();
require 'conexao.php'; // seu PDO $pdo

$mensagem = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['id_usuario'])) {
    // Debug: verificar se o POST está sendo recebido
    error_log("POST recebido. Dados: " . print_r($_POST, true));
    error_log("FILES recebido: " . print_r($_FILES, true));

    // Debug visível para o usuário
    $mensagem = "🔄 Formulário recebido! Processando...";

    $expectedFiles = [
        'foto_frente',
        'foto_lateral_esq',
        'foto_traseira',
        'foto_lateral_dir',
        'foto_interior_motorista',
        'foto_interior_passageiros',
        'foto_diagonal'
    ];

    $uploadDir = __DIR__ . '/uploads/veiculos/';
    if (!is_dir($uploadDir))
        mkdir($uploadDir, 0755, true);

    $uploadedPaths = [];

    try {
        // ===== Validação dos campos obrigatórios =====
        // ===== Validação e saneamento dos campos =====
        $chassi = strtoupper(trim($_POST['chassi'] ?? ''));
        $placa = strtoupper(trim($_POST['placa'] ?? ''));
        $cor = trim($_POST['cor'] ?? '');

        // PREÇO: remove pontuação e converte para float
        $preco = str_replace(['.', ','], '', $_POST['preco'] ?? '');
        if (!$preco || !is_numeric($preco)) {
            throw new Exception("Preço inválido. Valor recebido: '$preco'");
        }
        $preco = (float)$preco;

        // MODELO e ANO
        $modelo = $_POST['modelo'] ?? '';
        if (!$modelo) throw new Exception("Selecione um modelo");
        $ano = $_POST['ano'] ?? '';
        if (!$ano) throw new Exception("Selecione um ano");

        // TÍTULO e DESCRIÇÃO (escapando HTML para evitar XSS)
        $titulo = htmlspecialchars(trim($_POST['titulo'] ?? ''));
        $descricao = htmlspecialchars(trim($_POST['descricao'] ?? ''));

        // CHASSI
        if (!$chassi || !preg_match('/^[A-HJ-NPR-Z0-9]{17}$/', $chassi)) {
            throw new Exception("Chassi inválido. Deve ter 17 caracteres alfanuméricos (exceto I, O, Q). Valor recebido: '$chassi'");
        }

        // Validação da placa (Antiga: ABC1234 | Mercosul: ABC1D23)
        if (!preg_match('/^[A-Z]{3}[0-9][A-Z0-9][0-9]{2}$/', $placa)) {
            throw new Exception("Placa inválida. Formato aceito: ABC1234 ou ABC1D23");
        }

        // COR
        if (!$cor) {
            throw new Exception("Informe a cor do veículo.");
        }


        if (!$preco || !is_numeric($preco)) {
            throw new Exception("Preço inválido. Valor recebido: '$preco'");
        }

        if (!$modelo)
            throw new Exception("Selecione um modelo. Valor recebido: '$modelo'");
        if (!$ano)
            throw new Exception("Selecione um ano. Valor recebido: '$ano'");

        // Debug: mostrar dados validados
        error_log("Dados validados - Chassi: $chassi, Placa: $placa, Cor: $cor, Preço: $preco, Modelo: $modelo, Ano: $ano");

        // Debug visível
        $mensagem = "✅ Dados validados! Iniciando upload das fotos...";

        // ===== Upload das fotos =====
        // ===== Upload das fotos com redimensionamento =====
        foreach ($expectedFiles as $field) {
            if (empty($_FILES[$field]) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
                throw new Exception("Foto obrigatória faltando: $field");
            }

            $file = $_FILES[$field];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            if (!in_array($ext, $allowed)) {
                throw new Exception("Formato inválido em $field");
            }

            $safeName = uniqid('veic_') . '.' . $ext;
            $dest = $uploadDir . $safeName;

            // ===== Redimensionar imagem =====
            $maxWidth = 1024;
            $maxHeight = 768;

            list($width, $height, $type) = getimagesize($file['tmp_name']);
            $ratio = $width / $height;

            if ($width > $maxWidth) {
                $width = $maxWidth;
                $height = $width / $ratio;
            }
            if ($height > $maxHeight) {
                $height = $maxHeight;
                $width = $height * $ratio;
            }

            switch ($type) {
                case IMAGETYPE_JPEG:
                    $src = imagecreatefromjpeg($file['tmp_name']);
                    break;
                case IMAGETYPE_PNG:
                    $src = imagecreatefrompng($file['tmp_name']);
                    break;
                case IMAGETYPE_WEBP:
                    $src = imagecreatefromwebp($file['tmp_name']);
                    break;
                default:
                    throw new Exception("Formato de imagem não suportado: $field");
            }

            $dst = imagecreatetruecolor($width, $height);

            if ($type == IMAGETYPE_PNG || $type == IMAGETYPE_WEBP) {
                imagecolortransparent($dst, imagecolorallocatealpha($dst, 0, 0, 0, 127));
                imagealphablending($dst, false);
                imagesavealpha($dst, true);
            }

            imagecopyresampled($dst, $src, 0, 0, 0, 0, $width, $height, imagesx($src), imagesy($src));

            switch ($type) {
                case IMAGETYPE_JPEG:
                    imagejpeg($dst, $dest, 85);
                    break;
                case IMAGETYPE_PNG:
                    imagepng($dst, $dest, 6);
                    break;
                case IMAGETYPE_WEBP:
                    imagewebp($dst, $dest, 85);
                    break;
            }

            imagedestroy($src);
            imagedestroy($dst);

            $uploadedPaths[] = 'uploads/veiculos/' . $safeName;
        }

        // Debug: mostrar fotos carregadas
        error_log("Fotos carregadas: " . count($uploadedPaths) . " arquivos");
        $mensagem = "✅ Fotos carregadas! Salvando no banco de dados...";


        // ===== Transação =====
        error_log("Iniciando transação no banco de dados");
        $pdo->beginTransaction();

        // ===== Checar duplicatas =====
        $check = $pdo->prepare("SELECT id_DetVeiculo FROM tbl_DetVeiculo WHERE detChassi = :chassi OR detPlaca = :placa LIMIT 1");
        $check->execute([':chassi' => $chassi, ':placa' => $placa]);
        if ($check->fetch()) {
            throw new Exception("Chassi ou placa já cadastrado(a).");
        }

        // ===== Inserir tbl_DetVeiculo =====
        $sqlDet = "INSERT INTO tbl_DetVeiculo (detChassi, detPlaca, detCor) VALUES (:chassi, :placa, :cor)";
        $stmtDet = $pdo->prepare($sqlDet);
        $stmtDet->execute([
            ':chassi' => $chassi,
            ':placa' => $placa,
            ':cor' => $cor
        ]);
        $detId = $pdo->lastInsertId();

        // ===== Inserir tblVeiculo sem depender de FK para tblModelo =====
        $fotoPrincipal = $uploadedPaths[0];
        $nomeModelo = trim($_POST['modelo_nome']);     // Nome do modelo
        $codigoModelo = $_POST['modelo_codigo'] ?? ''; // Código FIPE (opcional)

        $sqlVei = "INSERT INTO tblVeiculo 
    (veiUsuario_id, veiModelo_nome, veiModelo_codigo, veiAno, veiPreco, veiDetVeiculo_id, veiTitulo, veiDescricao, veiFoto_principal)
    VALUES 
    (:usuario, :modelo_nome, :modelo_codigo, :ano, :preco, :detalhe, :titulo, :descricao, :foto_principal)";

        $stmtVei = $pdo->prepare($sqlVei);
        $stmtVei->execute([
            ':usuario' => $_SESSION['id_usuario'],
            ':modelo_nome' => $nomeModelo,
            ':modelo_codigo' => $codigoModelo,
            ':ano' => $ano,
            ':preco' => (float)$preco,
            ':detalhe' => $detId,
            ':titulo' => $titulo,
            ':descricao' => $descricao,
            ':foto_principal' => $fotoPrincipal
        ]);

        $veiculoId = $pdo->lastInsertId();


        // ===== Inserir fotos =====
        $sqlFoto = $pdo->prepare("INSERT INTO tblFotos_veiculos (fotVeiculo_id, fotUrl_foto) VALUES (:veiculo, :foto)");
        foreach ($uploadedPaths as $path) {
            $sqlFoto->execute([':veiculo' => $veiculoId, ':foto' => $path]);
        }

        $pdo->commit();
        $mensagem = "✅ Veículo anunciado com sucesso!";
    } catch (Exception $e) {
        // remover arquivos em caso de erro
        foreach ($uploadedPaths as $p) {
            $f = __DIR__ . '/' . $p;
            if (file_exists($f))
                @unlink($f);
        }
        if ($pdo->inTransaction())
            $pdo->rollBack();
        $mensagem = "❌ Erro: " . $e->getMessage();
    }
}
?>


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

    <section class="page-header">
        <div class="container">
            <h1>Venda seu veículo na <span class="brand-highlight">SafeCar</span></h1>
            <p>Anuncie seu carro ou moto para milhões de compradores</p>
        </div>
    </section>

    <section class="sell-section">
        <div class="container">
            <div class="sell-content">
                <div class="sell-info">
                    <?php if (isset($_SESSION['id_usuario'])): ?>
                        <h2>Anuncie seu veículo</h2>
                        <p>Preencha o formulário abaixo para anunciar seu carro ou moto.</p>

                        <?php if ($mensagem): ?>
                            <div class="mensagem">
                                <?= $mensagem ?>
                            </div>
                        <?php endif; ?>
                        <form id="form-venda" action="vender.php" method="POST" enctype="multipart/form-data">

                            <!-- Campos ocultos para nome e código do modelo -->
                            <input type="hidden" id="modelo_nome" name="modelo_nome">
                            <input type="hidden" id="modelo_codigo" name="modelo_codigo">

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
                                <select id="ano" name="ano" class="form-control" required>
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
                                            <input type="file" id="foto_frente" name="foto_frente" class="form-control"
                                                accept="image/*" capture="environment" required>
                                        </div>
                                        <div>
                                            <label for="foto_lateral_esq">Lateral esquerda:</label>
                                            <input type="file" id="foto_lateral_esq" name="foto_lateral_esq"
                                                class="form-control" accept="image/*" capture="environment" required>
                                        </div>
                                        <div>
                                            <label for="foto_traseira">Traseira:</label>
                                            <input type="file" id="foto_traseira" name="foto_traseira" class="form-control"
                                                accept="image/*" capture="environment" required>
                                        </div>
                                        <div>
                                            <label for="foto_lateral_dir">Lateral direita:</label>
                                            <input type="file" id="foto_lateral_dir" name="foto_lateral_dir"
                                                class="form-control" accept="image/*" capture="environment" required>
                                        </div>
                                        <div>
                                            <label for="foto_interior_motorista">Interior motorista:</label>
                                            <input type="file" id="foto_interior_motorista" name="foto_interior_motorista"
                                                class="form-control" accept="image/*" capture="environment" required>
                                        </div>
                                        <div>
                                            <label for="foto_interior_passageiros">Interior passageiros:</label>
                                            <input type="file" id="foto_interior_passageiros"
                                                name="foto_interior_passageiros" class="form-control" accept="image/*"
                                                capture="environment" required>
                                        </div>
                                        <div>
                                            <label for="foto_diagonal">Diagonal (farol esquerdo):</label>
                                            <input type="file" id="foto_diagonal" name="foto_diagonal" class="form-control"
                                                accept="image/*" capture="environment" required>
                                        </div>
                                    </div>
                                    <small style="color:#888;">Envie uma foto para cada ângulo solicitado.</small>
                                </div>
                                <div class="form-group">
                                    <label for="chassi">Chassi:</label>
                                    <input type="text" id="chassi" name="chassi" class="form-control" required
                                        maxlength="17" pattern="[A-HJ-NPR-Z0-9]{17}"
                                        title="Chassi deve ter 17 caracteres alfanuméricos (sem I, O ou Q)"
                                        placeholder="Ex: 9BWZZZ377VT004251">
                                </div>

                                <div class="form-group">
                                    <label for="placa">Placa:</label>
                                    <input type="text" id="placa" name="placa" class="form-control" required maxlength="7"
                                        pattern="[A-Z]{3}[0-9]{4}" title="Formato da placa: ABC1234"
                                        placeholder="Ex: ABC1234">
                                </div>

                                <div class="form-group">
                                    <label for="cor">Cor:</label>
                                    <input type="text" id="cor" name="cor" class="form-control" required
                                        pattern="[A-Za-zÀ-ÿ\s]+" title="A cor deve conter apenas letras"
                                        placeholder="Ex: Vermelho">
                                </div>

                                <div class="form-group">
                                    <label for="preco">Preço:</label>
                                    <input type="text" id="preco" name="preco" class="form-control" required pattern="\d+"
                                        title="Apenas números" placeholder="Ex: 35000">
                                </div>


                                <div class="form-group">
                                    <label for="descricao">Descrição:</label>
                                    <textarea id="descricao" name="descricao" class="form-control" rows="4"
                                        required></textarea>
                                </div>
                                <button type="submit" class="btn-primary">Anunciar</button>
                            </div>
                        </form>
                    <?php else: ?>
                        <h2>Para vender seu veículo, você precisa estar logado</h2>
                        <p>Faça login ou cadastre-se para anunciar seu carro ou moto de forma segura e alcançar milhares de
                            compradores interessados.</p>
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
                        <div class="footer-logo">
                            <img src="/placeholder.svg?height=50&width=120" alt="SafeCar">
                            <p>Seu carro ideal está aqui</p>
                        </div>
                    </div>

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
                            <li><a href="#avaliacao">Avaliar carro</a></li>
                            <li><a href="#dicas">Dicas de venda</a></li>
                        </ul>
                    </div>

                    <div class="footer-col">
                        <h4>Ajuda</h4>
                        <ul>
                            <li><a href="#contato">Contato</a></li>
                            <li><a href="#faq">FAQ</a></li>
                            <li><a href="sobre.php">Sobre nós</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="footer-container">
                <div class="footer-bottom-content">
                    <p>&copy; 2025 SafeCar. Todos os direitos reservados.</p>
                    <div class="social-icons">
                        <a href="#facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#twitter"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </footer>


    <script>

        function toggleSidebar() {
            document.getElementById("sidebar").classList.toggle("active");
            document.getElementById("overlay").classList.toggle("active");
        }

        document.addEventListener("DOMContentLoaded", function() {
            // Carregar marcas da API FIPE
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
                        })
                        .catch(err => console.error("Erro ao carregar modelos:", err));
                }
            });

            // Carregar anos ao selecionar modelo
            document.getElementById('modelo').addEventListener('change', function() {
                const marcaId = document.getElementById('marca').value;
                const modeloId = this.value;
                const selectAno = document.getElementById('ano');
                selectAno.innerHTML = '<option value="">Selecione o ano</option>';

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
                        })
                        .catch(err => console.error("Erro ao carregar anos:", err));
                }

                // Mostrar o restante do formulário só após escolher modelo
                const restante = document.getElementById('restante-formulario');
                if (this.value) {
                    // Preencher campos ocultos do formulário
                    const modeloSelecionado = this.selectedOptions[0].textContent;
                    document.getElementById('modelo_nome').value = modeloSelecionado;
                    document.getElementById('modelo_codigo').value = modeloId;

                    // Mostrar o restante do formulário
                    restante.style.display = 'block';
                } else {
                    restante.style.display = 'none';
                }
            });
        });

        document.addEventListener("DOMContentLoaded", function() {
            const inputs = document.querySelectorAll("input[type=file]");

            inputs.forEach(input => {
                input.addEventListener("change", function(e) {
                    const file = e.target.files[0];
                    if (!file) return;

                    // Criar preview
                    let previewId = input.id + "_preview";
                    let existing = document.getElementById(previewId);

                    if (!existing) {
                        existing = document.createElement("img");
                        existing.id = previewId;
                        existing.style.maxWidth = "150px";
                        existing.style.marginTop = "6px";
                        input.parentNode.appendChild(existing);
                    }

                    const reader = new FileReader();
                    reader.onload = function(ev) {
                        existing.src = ev.target.result;
                    };
                    reader.readAsDataURL(file);
                });
            });
        });


        document.addEventListener("DOMContentLoaded", function() {
            const placaInput = document.getElementById("placa");

            placaInput.addEventListener("input", function(e) {
                let value = e.target.value.toUpperCase(); // letras maiúsculas
                value = value.replace(/[^A-Z0-9]/g, ''); // remove caracteres inválidos

                // limita a 3 letras + 4 números
                if (value.length > 7) value = value.slice(0, 7);

                // força letras nas 3 primeiras posições
                let letras = value.slice(0, 3).replace(/[^A-Z]/g, '');
                let numeros = value.slice(3).replace(/[^0-9]/g, '');

                e.target.value = letras + numeros;
            });
        });

        document.getElementById('form-venda').addEventListener('submit', function(e) {
            console.log("Formulário submetido!");
        });
    </script>
</body>

</html>

<style>
/* Botão do menu */
.menu-btn {
  background: none;
  border: none;
  cursor: pointer;
  padding: 12px;
  display: flex;
  flex-direction: column;
  gap: 5px;
  position: absolute;
  right: 30px;
  top: 20px;
  z-index: 1002;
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
  right: -300px; /* inicia fora da tela */
  width: 300px;
  height: 100vh;
  background: #fff;
  box-shadow: -5px 0 15px rgba(0,0,0,0.1);
  transition: all 0.3s ease;
  z-index: 1001;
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
  top: 0;
  left: 0;
  width: 100%;
  height: 100vh;
  background: rgba(0,0,0,0.5);
  z-index: 1000;
  opacity: 0;
  visibility: hidden;
  transition: all 0.3s ease;
}

.overlay.active {
  opacity: 1;
  visibility: visible;
}



    /* Reset básico */
    body,
    html {
        margin: 0;
        padding: 0;
        font-family: 'Inter', sans-serif;
        background: #f5f5f5;
        box-sizing: border-box;
    }

    /* Página header */
    .page-header {
        background: #23272b;
        color: #fff;
        padding: 48px 16px 32px 16px;
        text-align: center;
    }

    .page-header .brand-highlight {
        color: #b71c1c;
    }

    /* Container do formulário e conteúdo */
    .sell-section .container {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        gap: 24px;
        padding: 32px 16px;
    }

    /* Conteúdo de venda */
    .sell-content {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 24px;
        width: 100%;
    }

    /* Formulário */
    .sell-info {
        background: #fff;
        padding: 32px;
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        max-width: 800px;
        width: 100%;
        text-align: center;
    }

    .sell-info h2 {
        margin-bottom: 16px;
        color: #b71c1c;
    }

    .sell-info p {
        margin-bottom: 24px;
        color: #555;
    }

    /* Form inputs */
    form .form-group {
        margin-bottom: 16px;
    }

    form label {
        display: block;
        margin-bottom: 6px;
        font-weight: 500;
        text-align: left;
    }

    form input[type="text"],
    form select,
    form textarea,
    form input[type="file"] {
        width: 100%;
        padding: 10px 12px;
        border-radius: 8px;
        border: 1px solid #ccc;
        font-size: 14px;
    }

    form textarea {
        resize: vertical;
    }

    /* Botão */
    .btn-primary {
        background: #b71c1c;
        color: #fff;
        border: none;
        padding: 12px 24px;
        font-size: 16px;
        border-radius: 8px;
        cursor: pointer;
        transition: 0.3s;
        width: 100%;
        margin-top: 12px;
    }

    .btn-primary:hover {
        background: #8f1414;
    }

    /* Fotos preview */
    #restante-formulario>.form-group:nth-child(2) {
        margin-bottom: 24px;
    }

    #restante-formulario .form-group div {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        justify-content: center;
        /* centraliza blocos de fotos */
    }

    #restante-formulario .form-group div>div {
        flex: 1 1 150px;
        display: flex;
        flex-direction: column;
        align-items: center;
        /* centraliza cada input individual */
    }

    #restante-formulario input[type="file"] {
        width: 100%;
        cursor: pointer;
    }

    #restante-formulario img {
        margin-top: 6px;
        width: 100%;
        max-width: 180px;
        border-radius: 8px;
        border: 1px solid #ccc;
    }

    /* Responsividade */
    @media (min-width: 768px) {
        .sell-content {
            flex-direction: row;
            align-items: flex-start;
            justify-content: center;
            gap: 32px;
        }

        .sell-image {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .sell-image img {
            max-width: 100%;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .sell-info {
            flex: 1;
        }
    }

   
</style>