<?php
session_start();
require_once "conexao.php";

if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'PROFESSOR') {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    echo "Aluno não encontrado.";
    exit;
}

$id = $_GET['id'];
$usuario_id = $_SESSION['id_usuario'];

// pega o id do professor
$sqlProf = "SELECT id FROM professores WHERE usuario_id = :usuario_id";
$stmtProf = $conn->prepare($sqlProf);
$stmtProf->bindValue(":usuario_id", $usuario_id);
$stmtProf->execute();
$professor = $stmtProf->fetch(PDO::FETCH_ASSOC);

if (!$professor) {
    echo "Professor não encontrado.";
    exit;
}

$professor_id = $professor['id'];

// excluir aluno (somente do professor logado)
$sql = "DELETE FROM alunos WHERE id = :id AND professor_id = :professor_id";
$stmt = $conn->prepare($sql);
$stmt->bindValue(":id", $id);
$stmt->bindValue(":professor_id", $professor_id);
$stmt->execute();

header("Location: listar_alunos.php");
exit;