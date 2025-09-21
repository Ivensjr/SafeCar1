<?php
// Configurações do banco de dados
$host = 'br612.hostgator.com.br';      // Endereço do servidor MySQL
$port = '3306';                        // Porta do MySQL
$usuario = 'hubsap45_usrsafecar';      // Nome de usuário do MySQL
$senha = '6rDbrincoszS^u';            // Senha do MySQL
$banco = 'hubsap45_bd_safecar';        // Nome do banco de dados

try {
    // Cria a conexão PDO
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$banco;charset=utf8", $usuario, $senha);
    
    // Configura o PDO para lançar exceções em caso de erro
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Configura o PDO para retornar arrays associativos por padrão
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
} catch(PDOException $e) {
    die("Falha na conexão: " . $e->getMessage());
}

// Também mantém a conexão MySQLi para compatibilidade com outros arquivos
$conn = new mysqli($host, $usuario, $senha, $banco);

// Verifica se houve erro na conexão MySQLi
if ($conn->connect_error) {
    die("Falha na conexão MySQLi: " . $conn->connect_error);
}
