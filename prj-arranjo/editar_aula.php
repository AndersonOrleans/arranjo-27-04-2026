<?php
session_start();

require_once "conexao.php";

if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'PROFESSOR') {
    header("Location: login.php");
    exit;
}

$idUsuario = $_SESSION['id_usuario'];
$idAula = $_GET['id'] ?? null;

if (!$idAula) {
    die("Aula não informada.");
}

$sqlProfessor = "SELECT id FROM professores WHERE usuario_id = ?";
$stmtProfessor = $conn->prepare($sqlProfessor);
$stmtProfessor->execute([$idUsuario]);
$professor = $stmtProfessor->fetch(PDO::FETCH_ASSOC);

if (!$professor) {
    die("Professor não encontrado.");
}

$idProfessor = $professor['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = $_POST['data'];
    $horaInicio = $_POST['hora_inicio'];
    $duracao = $_POST['duracao'];
    $tipo = $_POST['tipo'];
    $observacao = $_POST['observacao'];

    $sql = "
        UPDATE aulas
        SET data = ?, hora_inicio = ?, duracao = ?, tipo = ?, observacao = ?
        WHERE id = ? AND professor_id = ?
    ";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        $data,
        $horaInicio,
        $duracao,
        $tipo,
        $observacao,
        $idAula,
        $idProfessor
    ]);

    header("Location: agenda.php");
    exit;
}

$sqlAula = "SELECT * FROM aulas WHERE id = ? AND professor_id = ?";
$stmtAula = $conn->prepare($sqlAula);
$stmtAula->execute([$idAula, $idProfessor]);
$aula = $stmtAula->fetch(PDO::FETCH_ASSOC);

if (!$aula) {
    die("Aula não encontrada.");
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Aula</title>
</head>
<body>

<h2>Editar Aula</h2>

<form method="post">

    <label>Data da aula:</label><br>
    <input type="date" name="data" value="<?= htmlspecialchars($aula['data']) ?>" required>

    <br><br>

    <label>Horário:</label><br>
    <input type="time" name="hora_inicio" value="<?= substr($aula['hora_inicio'], 0, 5) ?>" required>

    <br><br>

    <label>Duração em minutos:</label><br>
    <input type="number" name="duracao" value="<?= htmlspecialchars($aula['duracao']) ?>" min="1" required>

    <br><br>

    <label>Tipo de aula:</label><br>
    <select name="tipo" required>
        <option value="PRESENCIAL" <?= $aula['tipo'] === 'PRESENCIAL' ? 'selected' : '' ?>>Presencial</option>
        <option value="ONLINE" <?= $aula['tipo'] === 'ONLINE' ? 'selected' : '' ?>>Online</option>
    </select>

    <br><br>

    <label>Observação:</label><br>
    <textarea name="observacao" rows="4"><?= htmlspecialchars($aula['observacao']) ?></textarea>

    <br><br>

    <button type="submit">Salvar alterações</button>

</form>

<br>

<a href="agenda.php">Voltar para agenda</a>

</body>
</html>