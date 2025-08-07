<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../index.php');
    exit;
}

$nome  = $_SESSION['usuario_nome'] ?? '';
$cpf   = $_SESSION['usuario_cpf'] ?? '';
$setor = $_SESSION['usuario_setor'] ?? '';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Solicitação de EPI</title>
</head>
<body>
    <h2>Solicitação de EPI</h2>

    <form action="../salvar/salvar_epi.php" method="post">
        <input type="hidden" name="nome" value="<?php echo htmlspecialchars($nome); ?>">
        <input type="hidden" name="cpf" value="<?php echo htmlspecialchars($cpf); ?>">
        <input type="hidden" name="setor" value="<?php echo htmlspecialchars($setor); ?>">

        <label for="tipo_epi">Tipo de EPI:</label>
        <select name="tipo_epi" id="tipo_epi" required>
            <option value="">Selecione</option>
            <option value="Protetor Solar">Protetor Solar</option>
            <option value="Boné Árabe">Boné Árabe</option>
            <option value="Mangotes">Mangotes</option>
            <option value="Mangote">Mangote</option>
            <option value="Bota">Bota</option>
            <option value="Luvas">Luvas</option>
            <option value="Óculos de Proteção">Óculos de Proteção</option>
            <option value="Máscara Cirúrgica">Máscara Cirúrgica</option>
            <option value="Máscara">Máscara</option>
        </select>

        <label for="tamanho">Tamanho:</label>
        <select name="tamanho" id="tamanho" required>
            <option value="">Selecione</option>
            <option value="P">P</option>
            <option value="M">M</option>
            <option value="G">G</option>
            <option value="GG">GG</option>
            <?php
                for ($i = 30; $i <= 60; $i += 2) {
                    echo "<option value=\"$i\">$i</option>";
                }
            ?>
        </select>

        <label for="justificativa">Justificativa:</label>
        <input type="text" name="justificativa" id="justificativa" required placeholder="Descreva o motivo da solicitação">

        <button type="submit">Enviar Solicitação</button>
    </form>

    <p><a href="../dashboard/inicio.php">Voltar ao Início</a></p>
</body>
</html>
