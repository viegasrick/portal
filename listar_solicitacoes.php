<h3>Solicitações Pendentes</h3>

<?php
$tabelas = [
    'epi' => 'solicitacoes_epi',
    'uniforme' => 'solicitacoes_uniforme',
    'cracha' => 'solicitacoes_cracha',
    'material' => 'solicitacoes_material',
    'pagamento' => 'solicitacoes_pagamento'
];

foreach ($tabelas as $tipo => $tabela) {
    echo "<h4>" . ucfirst($tipo) . "</h4>";
    $stmt = $pdo->query("SELECT id, nome, cpf, setor, status FROM $tabela WHERE status = 'pendente' ORDER BY id DESC");
    $registros = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($registros) === 0) {
        echo "<p>Nenhuma solicitação pendente.</p>";
    } else {
        echo "<ul>";
        foreach ($registros as $r) {
            echo "<li><strong>{$r['nome']}</strong> ({$r['cpf']}) - {$r['setor']} 
            [<a href='atualizar_status.php?tipo=$tipo&id={$r['id']}' onclick=\"return confirm('Marcar como atendida?')\">Marcar como atendida</a>]
            </li>";
        }
        echo "</ul>";
    }
}
?>
