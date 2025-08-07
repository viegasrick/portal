<?php
session_start();
if (!isset($_SESSION['usuario_id']) || $_SESSION['perfil'] !== 'admin') {
    header('Location: login.php');
    exit;
}

require_once('../includes/db.php');

// Filtros
$filtro_tipo = $_GET['tipo'] ?? 'todos';
$filtro_status = $_GET['status'] ?? 'todos';

$tabelas = [
    'epi'       => 'solicitacoes_epi',
    'uniforme'  => 'solicitacoes_uniforme',
    'cracha'    => 'solicitacoes_cracha',
    'material'  => 'solicitacoes_material',
    'pagamento' => 'solicitacoes_pagamento'
];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Solicitações</title>
</head>
<body>

    <h2>Solicitações</h2>

    <form method="GET">
        <label>Tipo:</label>
        <select name="tipo">
            <option value="todos">Todos</option>
            <?php foreach ($tabelas as $chave => $nome): ?>
                <option value="<?= $chave ?>" <?= $filtro_tipo === $chave ? 'selected' : '' ?>><?= ucfirst($chave) ?></option>
            <?php endforeach; ?>
        </select>

        <label>Status:</label>
        <select name="status">
            <option value="todos" <?= $filtro_status === 'todos' ? 'selected' : '' ?>>Todos</option>
            <option value="pendente" <?= $filtro_status === 'pendente' ? 'selected' : '' ?>>Pendente</option>
            <option value="atendida" <?= $filtro_status === 'atendida' ? 'selected' : '' ?>>Atendida</option>
        </select>

        <button type="submit">Filtrar</button>
    </form>

    <hr>

    <?php
    foreach ($tabelas as $tipo => $tabela) {
        if ($filtro_tipo !== 'todos' && $filtro_tipo !== $tipo) continue;

        $query = "SELECT * FROM $tabela";
        $conditions = [];

        if ($filtro_status !== 'todos') {
            $conditions[] = "status = " . $pdo->quote($filtro_status);
        }

        if (!empty($conditions)) {
            $query .= " WHERE " . implode(" AND ", $conditions);
        }

        $query .= " ORDER BY id DESC";
        $stmt = $pdo->query($query);
        $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo "<h3>" . ucfirst($tipo) . "</h3>";

        if (count($resultados) === 0) {
            echo "<p>Nenhuma solicitação encontrada.</p>";
        } else {
            echo "<ul>";
            foreach ($resultados as $r) {
                echo "<li>";
                echo "<strong>{$r['nome']}</strong> - CPF: {$r['cpf']} - Setor: {$r['setor']} - Status: <strong>{$r['status']}</strong> ";

                if ($r['status'] === 'pendente') {
                    echo "[<a href='atualizar_status.php?tipo=$tipo&id={$r['id']}' onclick=\"return confirm('Marcar como atendida?')\">Marcar como atendida</a>] ";
                }

                // Caminho correto relativo à raiz do projeto
                $caminho_pdf = "/portal_empregado/pdf/$tipo/" . basename($r['caminho_pdf']);

                echo "[<a href='$caminho_pdf' target='_blank'>Ver PDF</a>]";
                echo "</li>";
            }
            echo "</ul>";
        }
    }
    ?>

    <p><a href="painel.php">← Voltar ao Painel</a></p>

</body>
</html>
