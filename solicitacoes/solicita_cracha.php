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
    <title>Solicitação de Crachá</title>
</head>
<body>
    <h2>Solicitação de Crachá</h2>

    <form action="../salvar/salvar_cracha.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="nome" value="<?php echo htmlspecialchars($nome); ?>">
        <input type="hidden" name="cpf" value="<?php echo htmlspecialchars($cpf); ?>">
        <input type="hidden" name="setor" value="<?php echo htmlspecialchars($setor); ?>">

        <label for="tipo_colaborador">Tipo de Solicitação:</label>
        <select name="tipo_colaborador" id="tipo_colaborador" required>
            <option value="">Selecione</option>
            <option value="Novo colaborador">Novo colaborador</option>
            <option value="Reposição por perda">Reposição por perda</option>
            <option value="Reposição por dano">Reposição por dano</option>
            <option value="Reposição por troca de setor">Reposição por troca de setor</option>
            <option value="Reposição por atualização de dados">Reposição por atualização de dados</option>
            <option value="Troca de layout do crachá">Troca de layout do crachá</option>
            <option value="Erro de impressão anterior">Erro de impressão anterior</option>
            <option value="Reemissão por mudança de função">Reemissão por mudança de função</option>
            <option value="Outro">Outro</option>
        </select>

        <label for="justificativa">Justificativa:</label>
        <input type="text" name="justificativa" id="justificativa" required placeholder="Descreva o motivo da solicitação">

        <label for="foto">Foto do Colaborador:</label>
        <input type="file" name="foto" id="foto" accept="image/*" required>

        <button type="submit">Enviar Solicitação</button>
    </form>

    <p><a href="../dashboard/inicio.php">Voltar ao Início</a></p>
</body>
</html>
