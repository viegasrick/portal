<?php
session_start();
if (!isset($_SESSION['usuario_id']) || $_SESSION['perfil'] !== 'admin') {
    header('Location: login.php');
    exit;
}

require_once '../includes/db.php';

// Buscar todos administradores
$stmt = $pdo->query("SELECT * FROM usuarios WHERE perfil = 'admin' ORDER BY criado_em DESC");
$administradores = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Administradores - Portal do Empregado</title>
</head>
<body>
    <h1>Administradores</h1>
    <p><a href="painel.php">← Voltar ao Painel</a></p>
    <p><a href="criar_administrador.php">+ Cadastrar Novo Administrador</a></p>
    <hr>

    <?php if ($administradores): ?>
        <table border="1" cellpadding="5" cellspacing="0">
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>CPF</th>
                <th>Setor</th>
                <th>Criado em</th>
                <th>Ações</th>
            </tr>
            <?php foreach ($administradores as $admin): ?>
                <tr>
                    <td><?= htmlspecialchars($admin['id']) ?></td>
                    <td><?= htmlspecialchars($admin['nome']) ?></td>
                    <td><?= htmlspecialchars($admin['cpf']) ?></td>
                    <td><?= htmlspecialchars($admin['setor']) ?></td>
                    <td><?= htmlspecialchars($admin['criado_em']) ?></td>
                    <td>
                        <a href="editar_administrador.php?id=<?= $admin['id'] ?>">Editar</a> |
                        <a href="remover_administrador.php?id=<?= $admin['id'] ?>" onclick="return confirm('Tem certeza que deseja remover este administrador?');">Remover</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>Nenhum administrador encontrado.</p>
    <?php endif; ?>
</body>
</html>
