<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../index.php');
    exit;
}

$cpf = $_SESSION['usuario_cpf'];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Minhas Solicitações</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h2 { color: #333; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th, td { padding: 10px; border: 1px solid #ccc; text-align: left; }
        th { background-color: #f4f4f4; }
        a { color: blue; text-decoration: none; }
    </style>
</head>
<body>

<h2>Minhas Solicitações</h2>

<?php
$tipos = [
    'solicitacoes_epi' => ['titulo' => 'EPI', 'campo_data' => 'data_solicitacao'],
    'solicitacoes_uniforme' => ['titulo' => 'Uniforme', 'campo_data' => 'data_solicitacao'],
    'solicitacoes_material' => ['titulo' => 'Material', 'campo_data' => 'data_solicitacao'],
    'solicitacoes_cracha' => ['titulo' => 'Crachá', 'campo_data' => 'data_solicitacao'],
    'solicitacoes_pagamento' => ['titulo' => 'Pagamento', 'campo_data' => 'data_solicitacao']
];

foreach ($tipos as $tabela => $info) {
    $titulo = $info['titulo'];
    $campoData = $info['campo_data'];

    echo "<h3>Solicitações de $titulo</h3>";

    $query = $pdo->prepare("SELECT * FROM $tabela WHERE cpf = ? ORDER BY $campoData DESC");
    $query->execute([$cpf]);
    $resultados = $query->fetchAll(PDO::FETCH_ASSOC);

    if (count($resultados) === 0) {
        echo "<p>Nenhuma solicitação de $titulo encontrada.</p>";
        continue;
    }

    echo "<table>
            <tr>
                <th>Data</th>
                <th>Setor</th>
                <th>Justificativa</th>
                <th>PDF</th>
            </tr>";

    foreach ($resultados as $row) {
        $dataEnvio = new DateTime($row[$campoData]);
        $data = $dataEnvio->format('d/m/Y H:i');
        $setor = htmlspecialchars($row['setor'] ?? '');
        $justificativa = htmlspecialchars($row['justificativa'] ?? ($row['observacoes'] ?? '-'));
        $pdfLink = $row['caminho_pdf'] ?? '';
        $link = $pdfLink ? "<a href='" . str_replace('../', '../', $pdfLink) . "' target='_blank'>Abrir PDF</a>" : '---';

        echo "<tr>
                <td>$data</td>
                <td>$setor</td>
                <td>$justificativa</td>
                <td>$link</td>
              </tr>";
    }

    echo "</table>";
}
?>

<a href="../dashboard/inicio.php">← Voltar</a>

</body>
</html>
