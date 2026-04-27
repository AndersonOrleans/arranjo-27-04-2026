<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style-login.css">
</head>
<body>

    <div class="container">
        <h2>Login do Sistema</h2>

        <form action="validar_login.php" method="post">
            <p>
                <label for="email">E-mail:</label>
                <input type="email" id="email" name="email" required>
            </p>

            <p>
                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" required>
            </p>

            <p>
                <button type="submit">Entrar</button>
            </p>
        </form>

        <p>
            <a href="recuperar_senha.php">Esqueceu a senha?</a>
        </p>
    </div>

</body>
</html>