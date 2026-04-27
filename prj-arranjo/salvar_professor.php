<?php
session_start();
require_once "conexao.php";

if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'ADM') {
    header("Location: login.php");
    exit;
}

try {

    $conn->beginTransaction();

    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
    $telefone = $_POST['telefone'];
    $especialidade = $_POST['especialidade'];
    $carga = $_POST['carga'];

    $sql = "SELECT COUNT(*) as total FROM usuarios WHERE tipo = 'PROFESSOR'";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

    $numero = $resultado['total'] + 1;
    $matricula = "PROF" . str_pad($numero, 3, "0", STR_PAD_LEFT);

    $sql = "INSERT INTO usuarios (email, senha, tipo, matricula)
            VALUES (:email, :senha, 'PROFESSOR', :matricula)";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(":email", $email);
    $stmt->bindValue(":senha", $senha);
    $stmt->bindValue(":matricula", $matricula);
    $stmt->execute();

    $usuario_id = $conn->lastInsertId();

    $sql = "INSERT INTO professores (nome, email, telefone, especialidade, carga_horaria_semanal, usuario_id)
            VALUES (:nome, :email, :telefone, :especialidade, :carga, :usuario_id)";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(":nome", $nome);
    $stmt->bindValue(":email", $email);
    $stmt->bindValue(":telefone", $telefone);
    $stmt->bindValue(":especialidade", $especialidade);
    $stmt->bindValue(":carga", $carga);
    $stmt->bindValue(":usuario_id", $usuario_id);
    $stmt->execute();

    $conn->commit();

    header("Location: painel_adm.php");
    exit;

} catch (Exception $e) {

    $conn->rollBack();
    echo "Erro ao cadastrar professor: " . $e->getMessage();
}