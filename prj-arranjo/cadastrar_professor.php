<?php
session_start();

if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'ADM') {
    header("Location: ../Usuarios/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Professor</title>

   <link rel="stylesheet" href="style-cadastro-professor.css">
</head>
<body>

<div class="container cadastro-professor">

    <h2>Cadastrar Professor</h2>

    <form action="salvar_professor.php" method="post">

        <div class="form-group">
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" required>
        </div>

        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
        </div>

        <div class="form-group">
            <label for="senha">Senha:</label>
            <input type="password" id="senha" name="senha" required>
        </div>

        <div class="form-group">
            <label for="telefone">Telefone:</label>
            <input type="text" id="telefone" name="telefone">
        </div>

        <div class="form-group">
            <label for="especialidade">Especialidade:</label>
            <input type="text" id="especialidade" name="especialidade">
        </div>

        <div class="form-group">
            <label for="carga">Carga Horária:</label>
            <input type="number" id="carga" name="carga">
        </div>

        <button type="submit">Salvar</button>

    </form>

   
    <a href="painel_adm.php" class="voltar">Voltar</a>

</div>

</body>
</html>