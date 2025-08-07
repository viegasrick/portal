<?php
session_start();
if (!isset($_SESSION['usuario_id']) || $_SESSION['perfil'] !== 'admin') {
    header('Location: login.php');
    exit;
}

require_once '../includes/db.php';

$setores = [
    'Administrativo',
    'Financeiro',
    'Recursos Humanos',
    'Compras'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $cpf = $_POST['cpf'];
    $setor = $_POST['setor'];
    $senha = password_hash($_POST['senha'], PASSWORD_BCRYPT);

    $stmt = $pdo->prepare("INSERT INTO usuarios (nome, cpf, setor, perfil, senha, criado_em) VALUES (?, ?, ?, 'admin', ?, NOW())");
    $stmt->execute([$nome, $cpf, $setor, $senha]);

    header('Location: administradores.php');
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Criar Administrador</title>
</head>
<body>
    <h1>Criar Administrador</h1>

    <p><a href="administradores.php">← Voltar</a></p>

    <form method="post">
        <label>Nome:<br><input type="text" name="nome" required></label><br><br>
        <label>CPF:<br><input type="text" name="cpf" required></label><br><br>
        <label>Setor:<br>
            <select name="setor" required>
                <option value="">Selecione...</option>
                <?php foreach ($setores as $s): ?>
                    <option value="<?= htmlspecialchars($s) ?>"><?= htmlspecialchars($s) ?></option>
                <?php endforeach; ?>
            </select>
        </label><br><br>
        <label>Senha:<br><input type="password" name="senha" required></label><br><br>
        <button type="submit">Criar</button>
    </form>
</body>
</html>
