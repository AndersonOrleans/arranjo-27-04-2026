<?php
session_start();

if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'PROFESSOR') {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel do Professor</title>

    <link rel="stylesheet" href="style-painel-professor.css">
</head>
<body>

<div class="container">

    <h2>Painel do Professor</h2>

    <p class="bem-vindo">Bem-vindo professor!</p>

    <p class="usuario">
        Matrícula: <?= htmlspecialchars($_SESSION['matricula'] ?? 'Não informada'); ?>
    </p>

    <div class="menu">
        <a href="cadastrar_aluno.php" class="btn cadastrar">Cadastrar Aluno(a)</a>
        <a href="listar_alunos.php" class="btn listar">Ver meus alunos</a>
        <a href="agenda.php" class="btn agenda">Agenda</a>
        <a href="logout.php" class="btn sair">Sair</a>
    </div>

</div>

</body>
</html>