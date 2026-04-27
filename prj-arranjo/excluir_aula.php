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

$sql = "DELETE FROM aulas WHERE id = ? AND professor_id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$idAula, $idProfessor]);

header("Location: agenda.php");
exit;