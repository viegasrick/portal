<?php
session_start();
$erro = isset($_GET['erro']) ? $_GET['erro'] : '';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <link rel="manifest" href="/manifest.json">
<link rel="manifest" href="/manifest.json">
<link rel="icon" type="image/png" sizes="192x192" href="/images/icon-192.png">
<link rel="apple-touch-icon" href="/images/icon-512.png">
<meta name="theme-color" content="#008ecf">

    <meta charset="UTF-8">
    <title>Login - Portal do Empregado</title>
</head>
<body>

    <h2>Login - Portal do Empregado</h2>

    <div id="mensagem-erro">
        <?php if ($erro === 'cpf'): ?>
            <p style="color:red;">CPF não cadastrado.</p>
        <?php elseif ($erro === 'senha'): ?>
            <p style="color:red;">Senha incorreta.</p>
        <?php elseif ($erro === 'campos'): ?>
            <p style="color:red;">Preencha todos os campos.</p>
        <?php endif; ?>
    </div>

    <form action="login/login.php" method="post">
        <label for="cpf">CPF:</label>
        <input type="text" name="cpf" id="cpf" maxlength="14" oninput="mascaraCPF(this)" required>

        <label for="senha">Senha:</label>
        <input type="password" name="senha" id="senha" required>

        <button type="submit">Entrar</button>
    </form>

    <form action="cadastro/cadastro.php" method="get">
        <button type="submit">Cadastrar</button>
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

        // Remove mensagem de erro da URL e da tela ao atualizar
        if (window.location.search.includes('erro')) {
            const novaURL = window.location.href.split('?')[0];
            window.history.replaceState({}, document.title, novaURL);
        }
    </script>
<script>
if ('serviceWorker' in navigator) {
  navigator.serviceWorker.register('/sw.js')
    .then(reg => console.log('Service Worker registrado', reg))
    .catch(err => console.error('Erro ao registrar Service Worker', err));
}
</script>

</body>
</html>
