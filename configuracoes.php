<?php
session_start();
if (!isset($_SESSION['usuario_id']) || $_SESSION['perfil'] !== 'admin') {
    header('Location: login.php');
    exit;
}

require_once '../includes/db.php';

$id = $_SESSION['usuario_id'];
$msg = '';
$erro = '';

// Lista de setores válidos
$setores = ['Administrativo', 'Financeiro', 'Recursos Humanos', 'Compras'];

// Buscar dados do usuário logado
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->execute([$id]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

// Atualizar dados do usuário
if (isset($_POST['atualizar_dados'])) {
    $nome = $_POST['nome'];
    $cpf = $_POST['cpf'];
    $setor = $_POST['setor'];

    $stmt = $pdo->prepare("UPDATE usuarios SET nome = ?, cpf = ?, setor = ? WHERE id = ?");
    $stmt->execute([$nome, $cpf, $setor, $id]);
    $msg = "Dados atualizados com sucesso!";
}

// Alterar senha
if (isset($_POST['alterar_senha'])) {
    $senha_atual = $_POST['senha_atual'];
    $nova_senha = $_POST['nova_senha'];
    $confirmar_senha = $_POST['confirmar_senha'];

    if (!password_verify($senha_atual, $usuario['senha'])) {
        $erro = "Senha atual incorreta.";
    } elseif ($nova_senha !== $confirmar_senha) {
        $erro = "As senhas não coincidem.";
    } else {
        $hash = password_hash($nova_senha, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("UPDATE usuarios SET senha = ? WHERE id = ?");
        $stmt->execute([$hash, $id]);
        $msg = "Senha alterada com sucesso!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Configurações</title>
</head>
<body>
    <h1>Configurações</h1>
    <p><a href="painel.php">← Voltar ao Painel</a></p>

    <?php if ($msg): ?><p style="color: green"><?= htmlspecialchars($msg) ?></p><?php endif; ?>
    <?php if ($erro): ?><p style="color: red"><?= htmlspecialchars($erro) ?></p><?php endif; ?>

    <h2>Atualizar Dados</h2>
    <form method="post">
        <label>Nome:<br><input type="text" name="nome" value="<?= htmlspecialchars($usuario['nome']) ?>" required></label><br><br>
        <label>CPF:<br><input type="text" name="cpf" value="<?= htmlspecialchars($usuario['cpf']) ?>" required></label><br><br>
        <label>Setor:<br>
            <select name="setor" required>
                <?php foreach ($setores as $s): ?>
                    <option value="<?= $s ?>" <?= $usuario['setor'] == $s ? 'selected' : '' ?>><?= $s ?></option>
                <?php endforeach; ?>
            </select>
        </label><br><br>
        <button type="submit" name="atualizar_dados">Salvar Alterações</button>
    </form>

    <hr>

    <h2>Alterar Senha</h2>
    <form method="post">
        <label>Senha Atual:<br><input type="password" name="senha_atual" required></label><br><br>
        <label>Nova Senha:<br><input type="password" name="nova_senha" required></label><br><br>
        <label>Confirmar Nova Senha:<br><input type="password" name="confirmar_senha" required></label><br><br>
        <button type="submit" name="alterar_senha">Alterar Senha</button>
    </form>
</body>
</html>
