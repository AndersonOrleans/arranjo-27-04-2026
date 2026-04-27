<?php
session_start();
require_once "conexao.php";

if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'ADM') {
    header("Location: login.php");
    exit;
}

$sql = "SELECT p.*, u.matricula 
        FROM professores p
        JOIN usuarios u ON p.usuario_id = u.id";

$stmt = $conn->prepare($sql);
$stmt->execute();
$professores = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Professores</title>
    <link rel="stylesheet" href="style-listar-professor.css">
</head>
<body>

<div class="container">

    <h2>Lista de Professores</h2>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Matrícula</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Telefone</th>
                    <th>Especialidade</th>
                    <th>Carga Horária</th>
                    <th>Ações</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($professores as $professor) { ?>
                    <tr>
                        <td><?= $professor['id']; ?></td>
                        <td><?= $professor['matricula']; ?></td>
                        <td><?= $professor['nome']; ?></td>
                        <td><?= $professor['email']; ?></td>
                        <td><?= $professor['telefone']; ?></td>
                        <td><?= $professor['especialidade']; ?></td>
                        <td><?= $professor['carga_horaria_semanal']; ?></td>
                        <td class="acoes">
                            <a href="editar_professor.php?id=<?= $professor['id']; ?>" class="editar">Editar</a>
                            <a href="deletar_professor.php?id=<?= $professor['id']; ?>"
                               class="excluir"
                               onclick="return confirm('Tem certeza que deseja excluir este professor?')">
                                Excluir
                            </a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <a href="painel_adm.php" class="voltar">Voltar</a>

</div>

</body>
</html>