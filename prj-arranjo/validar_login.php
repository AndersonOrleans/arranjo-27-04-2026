<?php
session_start();
require_once "conexao.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit;
}

$email = $_POST['email'];
$senha = $_POST['senha'];

$sql = "SELECT * FROM usuarios WHERE email = :email";
$stmt = $conn->prepare($sql);
$stmt->bindValue(":email", $email);
$stmt->execute();

$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if ($usuario && password_verify($senha, $usuario['senha'])) {

    $_SESSION['id_usuario'] = $usuario['id'];
    $_SESSION['tipo'] = $usuario['tipo'];
    $_SESSION['matricula'] = $usuario['matricula'];

    if ($usuario['tipo'] === 'ADM') {
        header("Location: painel_adm.php");
        exit;
    } elseif ($usuario['tipo'] === 'PROFESSOR') {
        header("Location: painel_professor.php");
        exit;
    }

} else {
    echo "Email ou senha inválidos";
}