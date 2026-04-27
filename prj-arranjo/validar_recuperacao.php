<?php
session_start();
require_once "conexao.php";

$email = $_POST['email'];
$matricula = $_POST['matricula'];

$sql = "SELECT * FROM usuarios 
        WHERE email = :email AND matricula = :matricula";

$stmt = $conn->prepare($sql);
$stmt->bindValue(":email", $email);
$stmt->bindValue(":matricula", $matricula);
$stmt->execute();

$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if ($usuario) {

    $_SESSION['recuperar_id'] = $usuario['id'];

    header("Location: nova_senha.php");
    exit;

} else {
    echo "Dados inválidos";
}