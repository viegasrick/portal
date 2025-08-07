<?php
require_once('../includes/db.php');

if (!isset($_GET['tipo']) || !isset($_GET['id'])) {
    header('Location: painel.php');
    exit;
}

$tipo = $_GET['tipo']; // exemplo: 'epi', 'uniforme', etc.
$id   = intval($_GET['id']);

// Mapeamento da tabela conforme o tipo
$tabelas = [
    'epi'       => 'solicitacoes_epi',
    'uniforme'  => 'solicitacoes_uniforme',
    'cracha'    => 'solicitacoes_cracha',
    'material'  => 'solicitacoes_material',
    'pagamento' => 'solicitacoes_pagamento'
];

if (!array_key_exists($tipo, $tabelas)) {
    header('Location: painel.php');
    exit;
}

$tabela = $tabelas[$tipo];

// Atualiza o status para 'atendida'
$stmt = $pdo->prepare("UPDATE $tabela SET status = 'atendida' WHERE id = ?");
$stmt->execute([$id]);

header('Location: painel.php');
exit;
