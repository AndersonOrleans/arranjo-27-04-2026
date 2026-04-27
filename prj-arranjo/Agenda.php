<?php
session_start();

require_once "conexao.php";

if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'PROFESSOR') {
    header("Location: login.php");
    exit;
}

$idUsuario = $_SESSION['id_usuario'];

$sqlProfessor = "SELECT id FROM professores WHERE usuario_id = ?";
$stmtProfessor = $conn->prepare($sqlProfessor);
$stmtProfessor->execute([$idUsuario]);
$professor = $stmtProfessor->fetch(PDO::FETCH_ASSOC);

if (!$professor) {
    die("Professor não encontrado.");
}

$idProfessor = $professor['id'];

$dataInicio = $_GET['data_inicio'] ?? '';
$dataFim = $_GET['data_fim'] ?? '';

$aulas = [];

if (!empty($dataInicio) && !empty($dataFim)) {

    $sql = "
        SELECT 
            aulas.id AS id_aula,
            alunos.nome AS nome_aluno,
            aulas.data,
            aulas.hora_inicio,
            aulas.tipo
        FROM aulas
        INNER JOIN alunos ON aulas.aluno_id = alunos.id
        WHERE aulas.professor_id = ?
        AND aulas.data BETWEEN ? AND ?
        ORDER BY aulas.data ASC, aulas.hora_inicio ASC
    ";

    $stmt = $conn->prepare($sql);
    $stmt->execute([$idProfessor, $dataInicio, $dataFim]);

    $aulas = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Agenda do Professor</title>
</head>
<body>

<h2>Agenda do Professor</h2>

<a href="cadastrar_aula.php">Agendar uma aula</a>

<br><br>

<form method="get">
    <label>Data inicial:</label><br>
    <input type="date" name="data_inicio" value="<?= htmlspecialchars($dataInicio) ?>" required><br><br>

    <label>Data final:</label><br>
    <input type="date" name="data_fim" value="<?= htmlspecialchars($dataFim) ?>" required><br><br>

    <button type="submit">Buscar agenda</button>
</form>

<hr>

<?php if (!empty($aulas)): ?>

    <h3>Aulas encontradas</h3>

    <table border="1" cellpadding="8">
        <tr>
            <th>Aluno</th>
            <th>Dia da aula</th>
            <th>Horário</th>
            <th>Tipo de aula</th>
            <th>Ações</th>
        </tr>

        <?php foreach ($aulas as $aula): ?>
            <tr>
                <td><?= htmlspecialchars($aula['nome_aluno']) ?></td>
                <td><?= date('d/m/Y', strtotime($aula['data'])) ?></td>
                <td><?= substr($aula['hora_inicio'], 0, 5) ?></td>
                <td><?= htmlspecialchars($aula['tipo']) ?></td>
                <td>
                    <a href="editar_aula.php?id=<?= $aula['id_aula'] ?>">Editar</a>

                    |

                    <a href="excluir_aula.php?id=<?= $aula['id_aula'] ?>"
                       onclick="return confirm('Tem certeza que deseja excluir esta aula?')">
                        Excluir
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>

    </table>

<?php elseif (!empty($dataInicio) && !empty($dataFim)): ?>

    <p>Nenhuma aula encontrada nesse período.</p>

<?php endif; ?>

<br>
<a href="painel_professor.php">Voltar</a>

</body>
</html>