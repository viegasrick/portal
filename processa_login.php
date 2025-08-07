<?php
session_start();
require_once('../includes/db.php'); // mantém o caminho correto

// Captura os dados do formulário
$cpf   = isset($_POST['cpf']) ? preg_replace('/\D/', '', $_POST['cpf']) : '';
$senha = $_POST['senha'] ?? '';

// Verifica se os campos foram preenchidos
if (empty($cpf) || empty($senha)) {
    header('Location: login.php?erro=campos');
    exit;
}

try {
    // Consulta no banco a tabela de administradores
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE cpf = ?");
    $stmt->execute([$cpf]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verifica se encontrou o administrador
    if (!$usuario) {
        header('Location: login.php?erro=cpf');
        exit;
    }

    // Verifica a senha
    if (!password_verify($senha, $usuario['senha'])) {
        header('Location: login.php?erro=senha');
        exit;
    }

    // Login OK: cria sessão
    $_SESSION['usuario_id']   = $usuario['id'];
    $_SESSION['usuario_nome'] = $usuario['nome'];
    $_SESSION['usuario_cpf']  = $usuario['cpf'];
    $_SESSION['perfil']       = 'admin';

    // Redireciona para o painel administrativo
    header('Location: painel.php');
    exit;

} catch (PDOException $e) {
    // Em produção, você pode registrar o erro em um log
    die("Erro ao conectar ou consultar o banco de dados.");
}
