<?php
session_start();

if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'ADM') {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel do ADM</title>

    <!-- CSS DO PAINEL -->
    <link rel="stylesheet" href="style-painel-adm.css">
</head>
<body>

<div class="container">

    <h2>Painel do ADM</h2>

    <p class="bem-vindo">Bem-vindo administrador!</p>

    <p class="usuario">
        Usuário ID: <?php echo $_SESSION['id_usuario']; ?>
    </p>

    <div class="menu">
        <a href="cadastrar_professor.php" class="btn">Cadastrar Professor</a>
        <a href="listar_professores.php" class="btn">Listar Professores</a>
        <a href="logout.php" class="btn sair">Sair</a>
    </div>

</div>

</body>
</html>