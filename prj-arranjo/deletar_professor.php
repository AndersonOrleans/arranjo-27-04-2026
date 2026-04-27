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

$sql = "DELETE FROM professores WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->bindValue(":id", $id);
$stmt->execute();

header("Location: listar_professores.php");
exit;