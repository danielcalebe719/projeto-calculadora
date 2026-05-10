<?php
require_once 'conexao.php';

// Captura dos dados enviados via POST.
// O casting '(float)' garante que operações matemáticas não recebam injeções de string.
$forma_id = $_POST['forma'] ?? null;
$unidade  = $_POST['unidade'] ?? 'cm';
$medida1  = (float)($_POST['medida1'] ?? 0);
$medida2  = (float)($_POST['medida2'] ?? 0);

// Validação estrita: Aborta se o usuário tentar burlar o formulário.
if (!$forma_id) {
    die("Acesso inválido: Nenhuma entidade geométrica foi submetida.");
}

// 1. VALIDAÇÃO DE INTEGRIDADE REFERENCIAL
// Checa se a forma enviada pelo HTML realmente existe no banco de dados.
try {
    $stmtVerifica = $pdo->prepare("SELECT nome FROM formas_geometricas WHERE id = :id");
    $stmtVerifica->execute([':id' => $forma_id]);
    $formaBanco = $stmtVerifica->fetch(PDO::FETCH_ASSOC);

    if (!$formaBanco) {
        die("Anomalia de validação: O ID da forma geométrica é inexistente ou foi adulterado.");
    }

    $nomeForma = $formaBanco['nome'];
} catch (\PDOException $e) {
    die("Erro interno durante a etapa de validação de domínio.");
}

$area = 0;

// 2. PROCESSAMENTO LÓGICO-MATEMÁTICO
// A lógica matemática é inerente a cada forma, logo, o switch case aqui é justificável.
switch ($forma_id) {
    case '1': // Quadrado (Lado * Lado)
        $area = $medida1 * $medida1;
        $medida2 = null; // Anulamos o valor excedente para não sujar o banco de dados
        break;
    case '2': // Retângulo (Base * Altura)
        $area = $medida1 * $medida2;
        break;
    case '3': // Triângulo ((Base * Altura) / 2)
        $area = ($medida1 * $medida2) / 2;
        break;
    case '4': // Círculo (Pi * Raio^2)
        $area = pi() * pow($medida1, 2);
        $medida2 = null;
        break;
    default:
        die("Procedimento matemático não mapeado para esta entidade.");
}

// 3. PERSISTÊNCIA DE DADOS (INSERT)
try {
    // Utilizamos Prepared Statements (:variavel) para blindar o sistema contra SQL Injection.
    // Nunca concatene strings diretamente em consultas SQL.
    $sqlInsert = "INSERT INTO historico_calculos (forma_id, medida_1, medida_2, unidade, resultado_area)
                  VALUES (:forma_id, :medida_1, :medida_2, :unidade, :resultado_area)";

    $stmt = $pdo->prepare($sqlInsert);
    $stmt->execute([
        ':forma_id'      => $forma_id,
        ':medida_1'      => $medida1,
        ':medida_2'      => $medida2,
        ':unidade'       => $unidade,
        ':resultado_area' => $area
    ]);

} catch (\PDOException $e) {
    die("Falha na gravação do banco de dados. Contate o administrador do sistema.");
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Resultado do Cálculo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Resultado!</h1>

        <div class="resultado" style="display: block;">
            <p>Forma processada: <strong><?= htmlspecialchars($nomeForma) ?></strong></p>
            <p>Área final resultante: <strong><?= number_format($area, 2, ',', '.') ?> <?= htmlspecialchars($unidade) ?>²</strong></p>
        </div>

        <br>
        <a href="index.php" style="text-decoration: none;">
            <button type="button">Executar Novo Processamento</button>
        </a>
    </div>
</body>
</html>
