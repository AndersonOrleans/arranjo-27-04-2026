<?php
session_start();

if (!isset($_SESSION['recuperar_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Nova Senha</title>
</head>
<body>

<h2>Nova Senha</h2>

<form action="salvar_nova_senha.php" method="post">

    <p>
        <label for="senha">Nova senha:</label><br>
        <input type="password" id="senha" name="senha" required>
    </p>

    <p>
        <button type="submit">Salvar</button>
    </p>

</form>

</body>
</html>