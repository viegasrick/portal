<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro - Portal do Empregado</title>
</head>
<body>

    <h2>Cadastro</h2>

    <form action="salvar_cadastro.php" method="POST">
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" required>

        <label for="cpf">CPF:</label>
        <input type="text" id="cpf" name="cpf" maxlength="14" oninput="mascaraCPF(this)" required>

        <label for="setor">Setor:</label>
        <select id="setor" name="setor" required>
            <option value="">Selecione</option>
            <option value="TCA">TCA</option>
            <option value="SSP - STELECOM">SSP - STELECOM</option>
            <option value="IFBA – CAMAÇARI">IFBA – CAMAÇARI</option>
            <option value="IFBA - JUAZEIRO">IFBA - JUAZEIRO</option>
            <option value="IFBA - PORTO SEGURO">IFBA - PORTO SEGURO</option>
            <option value="IFBA - LHEUS">IFBA - LHEUS</option>
            <option value="EMLURB - NECROPOLES">EMLURB - NECRÓPOLES</option>
            <option value="EMLURB - WC">EMLURB - WC</option>
            <option value="BANCO DO BRASIL - 2194">BANCO DO BRASIL - 2194</option>
            <option value="BANCO DO BRASIL - 0686">BANCO DO BRASIL - 0686</option>
            <option value="DEPIN - POLICIA CIVIL">DEPIN - POLÍCIA CIVIL</option>
        </select>

        <label for="senha">Senha:</label>
        <input type="password" id="senha" name="senha" required>

        <button type="submit">Cadastrar</button>
        <button type="button" onclick="window.location.href='../index.php'">Sair</button>
    </form>

    <script>
        function mascaraCPF(campo) {
            campo.value = campo.value
                .replace(/\D/g, '')              // Remove tudo que não é dígito
                .replace(/(\d{3})(\d)/, '$1.$2') // Adiciona ponto
                .replace(/(\d{3})(\d)/, '$1.$2') // Segundo ponto
                .replace(/(\d{3})(\d{1,2})$/, '$1-$2') // Traço final
                .substring(0, 14);               // Limita o tamanho
        }
    </script>

</body>
</html>
