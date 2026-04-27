<?php
session_start();
require_once "conexao.php";

if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'ADM') {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: listar_professores.php");
    exit;
}

$id = $_GET['id'];

$sql = "SELECT * FROM professores WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->bindValue(":id", $id);
$stmt->execute();
$professor = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$professor) {
    echo "Professor não encontrado.";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];
    $especialidade = $_POST['especialidade'];
    $carga_horaria_semanal = $_POST['carga_horaria_semanal'];

    $sql = "UPDATE professores
            SET nome = :nome,
                email = :email,
                telefone = :telefone,
                especialidade = :especialidade,
                carga_horaria_semanal = :carga
            WHERE id = :id";

    $stmt = $conn->prepare($sql);
    $stmt->bindValue(":nome", $nome);
    $stmt->bindValue(":email", $email);
    $stmt->bindValue(":telefone", $telefone);
    $stmt->bindValue(":especialidade", $especialidade);
    $stmt->bindValue(":carga", $carga_horaria_semanal);
    $stmt->bindValue(":id", $id);
    $stmt->execute();

    header("Location: listar_professores.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Professor</title>

    <!-- CSS -->
    <link rel="stylesheet" href="style-editar-professor.css">
</head>
<body>

<div class="container">

    <h2>Editar Professor</h2>

    <form method="post">

        <div class="form-group">
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" value="<?= $professor['nome']; ?>" required>
        </div>

        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?= $professor['email']; ?>" required>
        </div>

        <div class="form-group">
            <label for="telefone">Telefone:</label>
            <input type="text" id="telefone" name="telefone" value="<?= $professor['telefone']; ?>">
        </div>

        <div class="form-group">
            <label for="especialidade">Especialidade:</label>
            <input type="text" id="especialidade" name="especialidade" value="<?= $professor['especialidade']; ?>">
        </div>

        <div class="form-group">
            <label for="carga_horaria_semanal">Carga Horária Semanal:</label>
            <input type="number" id="carga_horaria_semanal" name="carga_horaria_semanal" value="<?= $professor['carga_horaria_semanal']; ?>">
        </div>

        <button type="submit">Salvar Alterações</button>

    </form>

    <a href="listar_professores.php" class="voltar">Voltar</a>

</div>

</body>
</html>