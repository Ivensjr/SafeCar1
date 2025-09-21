<?php
// Configurações do banco de dados
$host = 'br612.hostgator.com.br:3306';      // Endereço do servidor MySQL (geralmente 'localhost')
$usuario = 'hubsap45_usrsafecar'; // Nome de usuário do MySQL
$senha = '6rDbrincoszS^u';     // Senha do MySQL
$banco = 'hubsap45_bd_safecar';     // Nome do banco de dados

// Cria a conexão
$conn = new mysqli($host, $usuario, $senha, $banco);

// Verifica se houve erro na conexão
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// Se chegou aqui, a conexão foi bem-sucedida
// Você pode usar a variável $conexao para executar consultas SQL

// Exemplo de uso (opcional):
// $resultado = $conexao->query("SELECT * FROM tabela");

// Não esqueça de fechar a conexão quando terminar
// $conexao->close();
