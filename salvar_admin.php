<?php
require_once('../includes/db.php');

$nome = $_POST['nome'] ?? '';
$cpf = preg_replace('/\D/', '', $_POST['cpf'] ?? '');
$senha = $_POST['senha'] ?? '';

if (empty($nome) || empty($cpf) || empty($senha)) {
    die("Preencha todos os campos.");
}

$hash = password_hash($senha, PASSWORD_DEFAULT);

// Verifica se CPF já existe
$stmt = $pdo->prepare("SELECT id FROM admins WHERE cpf = ?");
$stmt->execute([$cpf]);
if ($stmt->fetch()) {
    die("Administrador com esse CPF já existe.");
}

// Insere no banco
$stmt = $pdo->prepare("INSERT INTO admins (nome, cpf, senha) VALUES (?, ?, ?)");
if ($stmt->execute([$nome, $cpf, $hash])) {
    echo "Administrador cadastrado com sucesso. <a href='login.php'>Ir para login</a>";
} else {
    echo "Erro ao cadastrar.";
}
