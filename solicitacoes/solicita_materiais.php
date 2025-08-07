=<?php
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
    <title>Solicitação de Material</title>
</head>
<body>

<h2>Solicitação de Material</h2>

<form action="../salvar/salvar_material.php" method="post" id="form-material">
    <input type="hidden" name="nome" value="<?php echo htmlspecialchars($nome); ?>">
    <input type="hidden" name="cpf" value="<?php echo htmlspecialchars($cpf); ?>">
    <input type="hidden" name="setor" value="<?php echo htmlspecialchars($setor); ?>">

    <label>Material:</label>
    <select id="materiais">
        <option value="">Selecione</option>
        <option value="Água Sanitária 5L">Água Sanitária 5L</option>
        <option value="Desinfetante 5L">Desinfetante 5L</option>
        <option value="Saco de Lixo 100L">Saco de Lixo 100L</option>
        <option value="Saco de Lixo 60L">Saco de Lixo 60L</option>
        <option value="Sabão Líquido 5L">Sabão Líquido 5L</option>
        <option value="Desodorizador Frasco">Desodorizador Frasco</option>
        <option value="Vassoura UND">Vassoura UND</option>
        <option value="Vassoura de Pelo">Vassoura de Pelo</option>
        <option value="Álcool 1L">Álcool 1L</option>
        <option value="Esponja UND">Esponja UND</option>
        <option value="Limpa Vidro 5L">Limpa Vidro 5L</option>
        <option value="Multiuso 5L">Multiuso 5L</option>
        <option value="Luva">Luva</option>
        <option value="Pano de Chão">Pano de Chão</option>
        <option value="Flanelas">Flanelas</option>
    </select>

    <label>Quantidade:</label>
    <input type="number" id="quantidade" min="1" value="1">

    <button type="button" onclick="adicionarMaterial()">Adicionar</button>

    <label>Justificativa:</label>
    <input type="text" name="justificativa" required>

    <ul id="lista-materiais"></ul>
    <input type="hidden" name="materiais" id="materiais_input">

    <button type="submit">Enviar Solicitação</button>
</form>

<script>
    const lista = document.getElementById('lista-materiais');
    const inputMateriais = document.getElementById('materiais_input');
    let materiaisSelecionados = [];

    function adicionarMaterial() {
        const materialSelect = document.getElementById('materiais');
        const material = materialSelect.value;
        const quantidade = document.getElementById('quantidade').value;

        if (material && quantidade > 0) {
            materiaisSelecionados.push(`${material} (Qtd: ${quantidade})`);
            atualizarLista();
            materialSelect.selectedIndex = 0;
            document.getElementById('quantidade').value = 1;
        }
    }

    function atualizarLista() {
        lista.innerHTML = '';
        materiaisSelecionados.forEach(item => {
            const li = document.createElement('li');
            li.textContent = item;
            lista.appendChild(li);
        });
        inputMateriais.value = materiaisSelecionados.join(', ');
    }
</script>

</body>
</html>
