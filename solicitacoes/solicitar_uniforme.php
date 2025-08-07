<?php
session_start();

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../index.php');
    exit;
}

// Dados do usuário da sessão
$nome = $_SESSION['usuario_nome'] ?? '';
$cpf  = $_SESSION['usuario_cpf'] ?? '';
$setor = $_SESSION['usuario_setor'] ?? '';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Solicitação de Uniforme</title>
</head>
<body>
    <h2>Solicitação de Uniforme</h2>

    <form action="../salvar/salvar_uniforme.php" method="post">
        <input type="hidden" name="nome" value="<?php echo htmlspecialchars($nome); ?>">
        <input type="hidden" name="cpf" value="<?php echo htmlspecialchars($cpf); ?>">
        <input type="hidden" name="setor" value="<?php echo htmlspecialchars($setor); ?>">

        <label for="tipo_uniforme">Tipo de Uniforme:</label>
        <select name="tipo_uniforme" id="tipo_uniforme" required>
            <option value="">Selecione</option>
            <option value="Camiseta">Camiseta</option>
            <option value="Calça">Calça</option>
            <option value="Blusa">Blusa</option>
            <option value="Jaleco">Jaleco</option>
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
        <input type="text" name="justificativa" id="justificativa" placeholder="Descreva o motivo da solicitação" required>

        <button type="submit">Enviar Solicitação</button>
    </form>

    <p><a href="../dashboard/inicio.php">Voltar ao Início</a></p>
</body>
</html>
