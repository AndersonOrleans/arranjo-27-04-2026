<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Recuperar Senha</title>
</head>
<body>

<h2>Recuperar Senha</h2>

<form action="validar_recuperacao.php" method="post">

    <p>
        <label for="email">E-mail:</label><br>
        <input type="email" id="email" name="email" required>
    </p>

    <p>
        <label for="matricula">Matrícula:</label><br>
        <input type="text" id="matricula" name="matricula" required>
    </p>

    <p>
        <button type="submit">Continuar</button>
    </p>

</form>

<p>
    <a href="login.php">Voltar ao login</a>
</p>

</body>
</html>