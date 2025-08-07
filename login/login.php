<?php
session_start();
require_once('../includes/db.php'); // ajuste o caminho se necessário

// Captura os dados do formulário
$cpf   = isset($_POST['cpf']) ? preg_replace('/\D/', '', $_POST['cpf']) : '';
$senha = $_POST['senha'] ?? '';

// Verifica se os campos foram preenchidos
if (empty($cpf) || empty($senha)) {
    header('Location: ../index.php?erro=campos');
    exit;
}

// Consulta no banco
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE cpf = ?");
$stmt->execute([$cpf]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

// Verifica se encontrou o usuário
if (!$usuario) {
    header('Location: ../index.php?erro=cpf');
    exit;
}

// Verifica a senha
if (!password_verify($senha, $usuario['senha'])) {
    header('Location: ../index.php?erro=senha');
    exit;
}

// Login OK: cria sessão
$_SESSION['usuario_id']    = $usuario['id'];
$_SESSION['usuario_nome']  = $usuario['nome'];
$_SESSION['usuario_cpf']   = $usuario['cpf'];
$_SESSION['usuario_setor'] = $usuario['setor'] ?? '';
$_SESSION['perfil']        = $usuario['perfil'] ?? 'colaborador'; // assume colaborador por padrão

// Redireciona com base no perfil
if ($usuario['perfil'] === 'admin') {
    header('Location: ../admin/dashboard.php');
} else {
    header('Location: ../dashboard/inicio.php');
}
exit;
