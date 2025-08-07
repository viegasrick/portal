<?php
session_start();
$erro = isset($_GET['erro']) ? $_GET['erro'] : '';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login do Administrador - Portal do Empregado</title>
</head>
<body>

    <h2>Login do Administrador</h2>

    <div>
        <?php if ($erro === 'cpf'): ?>
            <p style="color:red;">CPF não cadastrado.</p>
        <?php elseif ($erro === 'senha'): ?>
            <p style="color:red;">Senha incorreta.</p>
        <?php elseif ($erro === 'campos'): ?>
            <p style="color:red;">Preencha todos os campos.</p>
        <?php endif; ?>
    </div>

    <form action="processa_login.php" method="post">
        <label for="cpf">CPF:</label>
        <input type="text" name="cpf" id="cpf" maxlength="14" oninput="mascaraCPF(this)" required>

        <label for="senha">Senha:</label>
        <input type="password" name="senha" id="senha" required>

        <button type="submit">Entrar</button>
    </form>

    <script>
        function mascaraCPF(campo) {
            campo.value = campo.value
                .replace(/\D/g, '')
                .replace(/(\d{3})(\d)/, '$1.$2')
                .replace(/(\d{3})(\d)/, '$1.$2')
                .replace(/(\d{3})(\d{1,2})$/, '$1-$2')
                .substring(0, 14);
        }

        if (window.location.search.includes('erro')) {
            const novaURL = window.location.href.split('?')[0];
            window.history.replaceState({}, document.title, novaURL);
        }
    </script>

</body>
</html>
