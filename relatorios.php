<?php
session_start();
if (!isset($_SESSION['usuario_id']) || $_SESSION['perfil'] !== 'admin') {
    header('Location: login.php');
    exit;
}
require_once '../includes/db.php';

$tipos = [
    'solicitacoes_epi' => 'Solicitação de EPI',
    'solicitacoes_uniforme' => 'Solicitação de Uniforme',
    'solicitacoes_material' => 'Solicitação de Materiais',
    'solicitacoes_cracha' => 'Solicitação de Crachá',
    'solicitacoes_pagamento' => 'Solicitação de Pagamento'
];

$cpf_filtro = $_GET['cpf'] ?? '';
$setor_filtro = $_GET['setor'] ?? '';
$tipo_solicitacao = $_GET['tipo'] ?? '';

$cpfs_unicos = [];
$setores_unicos = [];

foreach ($tipos as $tabela => $titulo) {
    $cols = $pdo->query("SHOW COLUMNS FROM $tabela")->fetchAll(PDO::FETCH_COLUMN);

    if (in_array('cpf', $cols)) {
        $cpfs = $pdo->query("SELECT DISTINCT cpf FROM $tabela WHERE cpf IS NOT NULL")->fetchAll(PDO::FETCH_COLUMN);
        $cpfs_unicos = array_merge($cpfs_unicos, $cpfs);
    }
    if (in_array('setor', $cols)) {
        $setores = $pdo->query("SELECT DISTINCT setor FROM $tabela WHERE setor IS NOT NULL")->fetchAll(PDO::FETCH_COLUMN);
        $setores_unicos = array_merge($setores_unicos, $setores);
    }
}

$cpfs_unicos = array_unique($cpfs_unicos);
sort($cpfs_unicos);
$setores_unicos = array_unique($setores_unicos);
sort($setores_unicos);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Relatórios - Portal do Empregado</title>
</head>
<body>
    <h1>Relatórios de Solicitações</h1>
    <p><a href="painel.php">← Voltar ao Painel</a></p>

    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'registro_excluido'): ?>
        <p style="color: green;">Registro excluído com sucesso.</p>
    <?php endif; ?>

    <form method="get">
        <select name="setor">
            <option value="">Todos os setores</option>
            <?php foreach ($setores_unicos as $setor): ?>
                <option value="<?= htmlspecialchars($setor) ?>" <?= $setor == $setor_filtro ? 'selected' : '' ?>><?= htmlspecialchars($setor) ?></option>
            <?php endforeach; ?>
        </select>

        <select name="cpf">
            <option value="">Todos os CPFs</option>
            <?php foreach ($cpfs_unicos as $cpf): ?>
                <option value="<?= htmlspecialchars($cpf) ?>" <?= $cpf == $cpf_filtro ? 'selected' : '' ?>><?= htmlspecialchars($cpf) ?></option>
            <?php endforeach; ?>
        </select>

        <select name="tipo">
            <option value="">Todos os Tipos</option>
            <?php foreach ($tipos as $key => $label): ?>
                <option value="<?= htmlspecialchars($key) ?>" <?= $tipo_solicitacao === $key ? 'selected' : '' ?>><?= $label ?></option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Filtrar</button>
    </form>
    <hr>

<?php
foreach ($tipos as $tabela => $titulo) {
    if ($tipo_solicitacao && $tipo_solicitacao !== $tabela) continue;

    echo "<h2>" . htmlspecialchars($titulo) . "</h2>";

    $colunas = $pdo->query("SHOW COLUMNS FROM $tabela")->fetchAll(PDO::FETCH_COLUMN);
    $temSetor = in_array('setor', $colunas);
    $temCpf = in_array('cpf', $colunas);
    $temFoto = in_array('foto', $colunas);
    $temPdf = in_array('caminho_pdf', $colunas);

    $query = "SELECT * FROM $tabela WHERE 1=1";
    $params = [];

    if ($temSetor && $setor_filtro) {
        $query .= " AND setor = :setor";
        $params[':setor'] = $setor_filtro;
    }
    if ($temCpf && $cpf_filtro) {
        $query .= " AND cpf = :cpf";
        $params[':cpf'] = $cpf_filtro;
    }

    $query .= " ORDER BY id DESC";
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($resultados) {
        echo "<table border='1' cellpadding='5' cellspacing='0'>";
        echo "<tr>";
        foreach (array_keys($resultados[0]) as $coluna) {
            echo "<th>" . htmlspecialchars($coluna) . "</th>";
        }
        if ($temPdf) echo "<th>PDF</th>";
        if ($temFoto) echo "<th>Foto</th>";
        echo "<th>Ações</th>";
        echo "</tr>";

        foreach ($resultados as $row) {
            echo "<tr>";
            foreach ($row as $valor) {
                echo "<td>" . htmlspecialchars($valor) . "</td>";
            }

            // PDF
            if ($temPdf) {
                echo "<td>";
                if (!empty($row['caminho_pdf'])) {
                    $pdfPath = $row['caminho_pdf'];
                    if (strpos($pdfPath, 'http://') !== 0 && strpos($pdfPath, 'https://') !== 0) {
                        $pdfPath = '/portal_empregado/' . ltrim($pdfPath, '/');
                    }
                    $pdfUrl = 'http://localhost' . $pdfPath;
                    echo "<a href='$pdfUrl' target='_blank'>Ver PDF</a> | ";
                    echo "<a href='$pdfUrl' download>Baixar PDF</a>";
                } else {
                    echo "-";
                }
                echo "</td>";
            }

            // Foto
            if ($temFoto) {
                echo "<td>";
                if (!empty($row['foto'])) {
                    $fotoPath = $row['foto'];
                    if (strpos($fotoPath, 'http://') !== 0 && strpos($fotoPath, 'https://') !== 0) {
                        $fotoPath = '/portal_empregado/' . ltrim($fotoPath, '/');
                    }
                    $fotoUrl = 'http://localhost' . $fotoPath;
                    echo "<img src='$fotoUrl' width='80' height='100'><br>";
                    echo "<a href='$fotoUrl' target='_blank'>Ver Foto</a> | ";
                    echo "<a href='$fotoUrl' download>Baixar Foto</a>";
                } else {
                    echo "-";
                }
                echo "</td>";
            }

            // Ações
            echo "<td>";
            echo "<a href='excluir_arquivo.php?tipo=" . urlencode($tabela) . "&id=" . urlencode($row['id']) . "' onclick=\"return confirm('Tem certeza que deseja excluir o registro completo?');\">Excluir Registro</a>";
            echo "</td>";

            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>Nenhuma solicitação encontrada.</p>";
    }
    echo "<hr>";
}
?>
</body>
</html>
