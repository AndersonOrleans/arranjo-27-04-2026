<?php
session_start();
require_once "conexao.php";

if (!isset($_SESSION['recuperar_id'])) {
    header("Location: login.php");
    exit;
}

$id = $_SESSION['recuperar_id'];
$senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

$sql = "UPDATE usuarios SET senha = :senha WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->bindValue(":senha", $senha);
$stmt->bindValue(":id", $id);
$stmt->execute();

unset($_SESSION['recuperar_id']);

echo "Senha alterada com sucesso!<br>";
echo "<a href='login.php'>Voltar ao login</a>";