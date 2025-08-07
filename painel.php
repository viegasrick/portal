<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

require_once('../includes/db.php');

// Consulta total de solicitações
$totalSolicitacoes = 0;
$tabelas = [
    'solicitacoes_epi',
    'solicitacoes_uniforme',
    'solicitacoes_cracha',
    'solicitacoes_material',
    'solicitacoes_pagamento'
];

foreach ($tabelas as $tabela) {
    $qtd = $pdo->query("SELECT COUNT(*) FROM $tabela")->fetchColumn();
    $totalSolicitacoes += $qtd;
}

// Consulta total de solicitações pendentes
$pendentes = 0;
foreach ($tabelas as $tabela) {
    $qtd = $pdo->query("SELECT COUNT(*) FROM $tabela WHERE status = 'pendente'")->fetchColumn();
    $pendentes += $qtd;
}

// Último login fictício (futuramente pode ser salvo em uma tabela de logins)
$ultimoLogin = date("d/m/Y H:i"); // por enquanto, exibe o horário atual
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel do Administrador</title>
</head>
<body>

    <h2>Bem-vindo, <?php echo htmlspecialchars($_SESSION['usuario_nome']); ?>!</h2>

    <nav>
        <ul>
            <li>🏠 <a href="painel.php">Visão Geral</a></li>
            <li>📄 <a href="solicitacoes.php">Solicitações</a></li>
            <li>📊 <a href="relatorios.php">Relatórios</a></li>
            <li>👥 <a href="administradores.php">Administradores</a></li>
            <li>⚙️ <a href="configuracoes.php">Configurações</a></li>
            <li>🚪 <a href="logout.php">Sair</a></li>
        </ul>
    </nav>

    <hr>

    <div style="margin-top: 20px;">
        <h3>Resumo</h3>
        <ul>
            <li>Total de solicitações: <?php echo $totalSolicitacoes; ?></li>
            <li>Último login: <?php echo $ultimoLogin; ?></li>
            <li>Solicitações pendentes: <?php echo $pendentes; ?></li>
        </ul>
    </div>

</body>
</html>
