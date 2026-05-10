<?php
// O 'require_once' garante que a conexão seja carregada apenas uma vez.
// Se o arquivo não existir, o script para imediatamente (Fatal Error).
require_once 'conexao.php';

// 1. BUSCA DE FORMAS GEOMÉTRICAS (DOMÍNIO DINÂMICO)
$formas = [];
try {
    // Buscamos as formas cadastradas no banco para popular o <select> do HTML.
    // Isso evita que tenhamos que escrever os <option> manualmente.
    $stmtFormas = $pdo->query("SELECT id, nome, quantidade_medidas FROM formas_geometricas ORDER BY id ASC");
    $formas = $stmtFormas->fetchAll(PDO::FETCH_ASSOC);
} catch (\PDOException $e) {
    echo "<script>console.error('Falha ao recuperar os metadados das formas geométricas.');</script>";
}

// 2. BUSCA DO HISTÓRICO COM JOIN
$historico = [];
try {
    // Em vez de criar uma função no PHP para traduzir o ID 1 para "Quadrado",
    // usamos o poder do banco de dados (JOIN) para mesclar a tabela de histórico com a de formas.
    $sqlHistorico = "
        SELECT h.id, h.resultado_area, h.unidade, f.nome AS nome_forma
        FROM historico_calculos h
        JOIN formas_geometricas f ON h.forma_id = f.id
        ORDER BY h.id DESC
    ";
    $stmtHist = $pdo->query($sqlHistorico);
    $historico = $stmtHist->fetchAll(PDO::FETCH_ASSOC);
} catch (\PDOException $e) {
    echo "<script>console.error('Falha ao carregar os registros de histórico.');</script>";
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora Geométrica</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">
        <h1>Calculadora de Áreas</h1>

        <form id="formCalculadora" action="processar.php" method="POST">

            <div class="grupo-input">
                <label for="forma">Escolha a Forma Geométrica:</label>
                <select name="forma" id="forma" required>
                    <option value="" data-medidas="0">Selecione...</option>

                    <?php foreach ($formas as $forma): ?>
                    <option value="<?= $forma['id'] ?>" data-medidas="<?= $forma['quantidade_medidas'] ?>">
                        <?= htmlspecialchars($forma['nome']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="grupo-input">
                <label>Unidade de Medida:</label>
                <input type="radio" id="unidade_cm" name="unidade" value="cm" checked>
                <label class="radio-label" for="unidade_cm">Centímetros (cm)</label>

                <input type="radio" id="unidade_m" name="unidade" value="m">
                <label class="radio-label" for="unidade_m">Metros (m)</label>
            </div>

            <div class="grupo-input" id="div-medida1">
                <label id="label-medida1" for="medida1">Medida 1:</label>
                <input type="number" step="0.01" name="medida1" id="medida1" required>
            </div>

            <div class="grupo-input" id="div-medida2">
                <label id="label-medida2" for="medida2">Medida 2:</label>
                <input type="number" step="0.01" name="medida2" id="medida2">
            </div>

            <button type="submit">Calcular Área</button>
        </form>
    </div>

    <div class="container">
        <h2>Histórico Recente</h2>
        <?php if (count($historico) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Forma</th>
                    <th>Área</th>
                    <th>Ação</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($historico as $linha): ?>
                <tr>
                    <td><?= htmlspecialchars($linha['nome_forma']) ?></td>
                    <td>
                        <?= number_format($linha['resultado_area'], 2, ',', '.') ?> <?= htmlspecialchars($linha['unidade']) ?>²
                    </td>
                    <td>
                        <a href="excluir.php?id=<?= $linha['id'] ?>" onclick="return confirm('Tem certeza que deseja apagar este cálculo do histórico?');">
                            <button type="button" class="btn-excluir">X</button>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <p style="text-align: center; color: #777;">Nenhum cálculo registrado.</p>
        <?php endif; ?>
    </div>

    <script src="script.js"></script>
</body>
</html>
