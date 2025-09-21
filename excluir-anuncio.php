<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require 'conexao.php';

header('Content-Type: application/json');

// Verificar se o usuário está logado
if (!isset($_SESSION['id_usuario'])) {
    echo json_encode(['success' => false, 'message' => 'Usuário não logado']);
    exit;
}

// Verificar se é uma requisição POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método não permitido']);
    exit;
}

// Obter dados do JSON
$input = json_decode(file_get_contents('php://input'), true);
$carro_id = $input['id'] ?? null;

if (!$carro_id) {
    echo json_encode(['success' => false, 'message' => 'ID do veículo não fornecido']);
    exit;
}

try {
    // Verificar se o veículo pertence ao usuário
    $check_sql = $conn->prepare("SELECT id_veiculo FROM tblVeiculo WHERE id_veiculo = ? AND id_usuario = ?");
    $check_sql->bind_param("ii", $carro_id, $_SESSION['id_usuario']);
    $check_sql->execute();
    $result = $check_sql->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Veículo não encontrado ou não pertence ao usuário']);
        exit;
    }
    
    // Iniciar transação
    $conn->begin_transaction();
    
    // Buscar fotos para deletar do servidor (desabilitado por enquanto)
    $fotos = [];
    
    // Deletar fotos do banco (desabilitado por enquanto)
    // $delete_fotos_sql = $conn->prepare("DELETE FROM tblFotos_veiculo WHERE id_veiculo = ?");
    // $delete_fotos_sql->bind_param("i", $carro_id);
    // $delete_fotos_sql->execute();
    
    // Deletar veículo
    $delete_veiculo_sql = $conn->prepare("DELETE FROM tblVeiculo WHERE id_veiculo = ? AND id_usuario = ?");
    $delete_veiculo_sql->bind_param("ii", $carro_id, $_SESSION['id_usuario']);
    $delete_veiculo_sql->execute();
    
    if ($delete_veiculo_sql->affected_rows === 0) {
        throw new Exception("Erro ao excluir veículo");
    }
    
    // Confirmar transação
    $conn->commit();
    
    // Deletar arquivos de foto do servidor
    foreach ($fotos as $foto) {
        $caminho_arquivo = $foto['fot_caminho'];
        if (file_exists($caminho_arquivo)) {
            unlink($caminho_arquivo);
        }
    }
    
    echo json_encode(['success' => true, 'message' => 'Anúncio excluído com sucesso']);
    
} catch (Exception $e) {
    // Reverter transação em caso de erro
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
} finally {
    $conn->close();
}
?>
