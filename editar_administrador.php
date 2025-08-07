<?php
session_start();
if (!isset($_SESSION['usuario_id']) || $_SESSION['perfil'] !== 'admin') {
    header('Location: login.php');
    exit;
}

require_once '../includes/db.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ? AND perfil = 'admin'");
$stmt->execute([$id]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$admin) {
    echo "Administrador não encontrado.";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $cpf = $_POST['cpf'];
    $setor = $_POST['setor'];

    if (!empty($_POST['senha'])) {
        $senha = password_hash($_POST['senha'], PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("UPDATE usuarios SET nome = ?, cpf = ?, setor = ?, senha = ? WHERE id = ?");
        $stmt->execute([$nome, $cpf, $setor, $senha, $id]);
    } else {
        $stmt = $pdo->prepare("UPDATE usuarios SET nome = ?, cpf = ?, setor = ? WHERE id = ?");
        $stmt->execute([$nome, $cpf, $setor, $id]);
    }

    header('Location: administradores.php');
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Editar Administrador</title>
</head>
<body>
    <h1>Editar Administrador</h1>
    <form method="post">
        <label>Nome:<br><input type="text" name="nome" value="<?= htmlspecialchars($admin['nome']) ?>" required></label><br><br>
        <label>CPF:<br><input type="text" name="cpf" value="<?= htmlspecialchars($admin['cpf']) ?>" required></label><br><br>
        <label>Setor:<br><input type="text" name="setor" value="<?= htmlspecialchars($admin['setor']) ?>"></label><br><br>
        <label>Nova Senha (deixe vazio para não alterar):<br><input type="password" name="senha"></label><br><br>
        <button type="submit">Salvar</button>
    </form>
</body>
</html>
