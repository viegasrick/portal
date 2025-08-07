<?php
session_start();
if (!isset($_SESSION['usuario_id']) || $_SESSION['perfil'] !== 'admin') {
    header('Location: login.php');
    exit;
}

require_once '../includes/db.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = ? AND perfil = 'admin'");
$stmt->execute([$id]);

header('Location: administradores.php');
exit;
?>
