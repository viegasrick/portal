<?php
require_once('../includes/db.php');

// Garante que o formulário foi enviado por POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cadastro.php');
    exit;
}

// Verifica se a conexão foi criada corretamente
if (!isset($pdo) || !$pdo) {
    die("Erro: conexão com o banco de dados falhou.");
}

// Captura e sanitiza os dados do formulário
$nome  = trim($_POST['nome'] ?? '');
$cpf   = trim($_POST['cpf'] ?? '');
$setor = trim($_POST['setor'] ?? '');
$senha = $_POST['senha'] ?? '';

// Remove máscara do CPF
$cpf_limpo = preg_replace('/\D/', '', $cpf);

// Valida campos obrigatórios
if (empty($nome) || empty($cpf_limpo) || empty($setor) || empty($senha)) {
    echo "<script>alert('Por favor, preencha todos os campos.'); window.location.href = 'cadastro.php';</script>";
    exit;
}

// Valida CPF com 11 dígitos numéricos
if (!preg_match('/^\d{11}$/', $cpf_limpo)) {
    echo "<script>alert('CPF inválido. Digite um CPF válido com 11 dígitos.'); window.location.href = 'cadastro.php';</script>";
    exit;
}

// Verifica se CPF já está cadastrado
$stmt = $pdo->prepare("SELECT id FROM usuarios WHERE cpf = ?");
$stmt->execute([$cpf_limpo]);

if ($stmt->rowCount() > 0) {
    echo "<script>alert('Este CPF já está cadastrado.'); window.location.href = 'cadastro.php';</script>";
    exit;
}

// Criptografa a senha
$senhaHash = password_hash($senha, PASSWORD_DEFAULT);

// Insere novo usuário
$sql = "INSERT INTO usuarios (nome, cpf, setor, senha) VALUES (?, ?, ?, ?)";
$stmt = $pdo->prepare($sql);
$stmt->execute([$nome, $cpf_limpo, $setor, $senhaHash]);

// Redireciona para o login
echo "<script>alert('Cadastro realizado com sucesso!'); window.location.href = '../index.php';</script>";
exit;
?>
