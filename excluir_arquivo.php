<?php
session_start();
if (!isset($_SESSION['usuario_id']) || $_SESSION['perfil'] !== 'admin') {
    header('Location: login.php');
    exit;
}

require_once '../includes/db.php';

$tabela = $_GET['tipo'] ?? '';
$id = $_GET['id'] ?? '';

if ($tabela && $id) {
    // Verifica se a tabela é permitida
    $tabelas_validas = [
        'solicitacoes_epi',
        'solicitacoes_uniforme',
        'solicitacoes_material',
        'solicitacoes_cracha',
        'solicitacoes_pagamento'
    ];

    if (in_array($tabela, $tabelas_validas)) {
        // Deleta o registro
        $stmt = $pdo->prepare("DELETE FROM $tabela WHERE id = :id");
        $stmt->execute([':id' => $id]);
    }
}

header('Location: relatorios.php?msg=registro_excluido');
exit;
