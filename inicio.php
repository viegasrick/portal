<?php
session_start();

// Verifica se o usuário está logado e se é colaborador
if (!isset($_SESSION['usuario_id']) || $_SESSION['perfil'] !== 'colaborador') {
    header("Location: ../index.php");
    exit;
}

// Formata o nome do usuário (primeira letra de cada palavra em maiúscula)
$nomeUsuario = isset($_SESSION['usuario_nome']) ? ucwords(strtolower($_SESSION['usuario_nome'])) : 'Usuário';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Portal do Empregado - Dashboard</title>
</head>
<body>

    <h2>Bem-vindo, <?php echo htmlspecialchars($nomeUsuario); ?>!</h2>
    <p>Escolha uma das opções abaixo:</p>

    <ul>
        <li><a href="../solicitacoes/solicitar_epi.php">Solicitar EPI</a></li>
        <li><a href="../solicitacoes/solicitar_uniforme.php">Solicitar Uniforme</a></li>
        <li><a href="../solicitacoes/solicita_cracha.php">Solicitar Crachá</a></li>
        <li><a href="../solicitacoes/solicita_materiais.php">Solicitar Materiais</a></li>
        <li><a href="../solicitacoes/solicita_pagamento.php">Solicitar Pagamento</a></li>
        <li><a href="../solicitacoes/visualizar_solicitacoes.php">Visualizar Solicitações</a></li>
    </ul>

    <form action="../logout.php" method="post">
        <button type="submit">Sair</button>
    </form>

</body>
</html>
