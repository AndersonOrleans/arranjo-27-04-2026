<?php
session_start();
require_once "conexao.php";

if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'PROFESSOR') {
    header("Location: login.php");
    exit;
}

$usuario_id = $_SESSION['id_usuario'];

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

$sql = "SELECT * FROM alunos WHERE professor_id = :professor_id ORDER BY nome ASC";
$stmt = $conn->prepare($sql);
$stmt->bindValue(":professor_id", $professor_id);
$stmt->execute();
$alunos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meus Alunos</title>

    <link rel="stylesheet" href="style-listar-alunos.css">
</head>
<body>

<div class="container">

    <h2>Meus Alunos</h2>

    <?php if (count($alunos) > 0): ?>

        <table>
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Telefone</th>
                    <th>Nível</th>
                    <th>Status Pagamento</th>
                    <th>Ações</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($alunos as $aluno): ?>
                    <tr>
                        <td><?= htmlspecialchars($aluno['nome']); ?></td>
                        <td><?= htmlspecialchars($aluno['email']); ?></td>
                        <td><?= htmlspecialchars($aluno['telefone']); ?></td>
                        <td><?= htmlspecialchars($aluno['nivel']); ?></td>
                        <td><?= htmlspecialchars($aluno['status_pagamento']); ?></td>
                        <td>
                            <a href="editar_aluno.php?id=<?= $aluno['id']; ?>" class="editar">Editar</a>

                            <a href="excluir_aluno.php?id=<?= $aluno['id']; ?>" 
                               class="excluir"
                               onclick="return confirm('Tem certeza que deseja excluir este aluno?')">
                               Excluir
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php else: ?>

        <p>Nenhum aluno cadastrado ainda.</p>

    <?php endif; ?>

    <a href="painel_professor.php" class="voltar">Voltar</a>

</div>

</body>
</html>