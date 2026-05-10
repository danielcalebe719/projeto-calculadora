<?php
require_once 'conexao.php';

// O operador de coalescência nula (??) previne alertas (warnings)
// caso o parâmetro 'id' não exista na URL.
$id = $_GET['id'] ?? null;

if ($id) {
    try {
        // Query de exclusão parametrizada.
        $sql = "DELETE FROM historico_calculos WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
    } catch (\PDOException $e) {
        // Em um projeto rigoroso, nós gravaríamos este erro no servidor.
        // O script continua rodando para ejetar o usuário de volta à tela inicial.
        error_log("Violação ou falha ao excluir ID " . $id);
    }
}

// Redirecionamento forçado (Cabeçalho HTTP 302 Found)
header("Location: index.php");
// O 'exit' garante que o servidor PHP encerre o processamento desta página imediatamente.
exit;
?>
