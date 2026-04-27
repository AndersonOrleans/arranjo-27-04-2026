<?php
session_start();

require_once "conexao.php";

if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'PROFESSOR') {
    header("Location: login.php");
    exit;
}

$idUsuario = $_SESSION['id_usuario'];

// Buscar professor logado
$sqlProfessor = "SELECT id FROM professores WHERE usuario_id = ?";
$stmtProfessor = $conn->prepare($sqlProfessor);
$stmtProfessor->execute([$idUsuario]);
$professor = $stmtProfessor->fetch(PDO::FETCH_ASSOC);

if (!$professor) {
    die("Professor não encontrado.");
}

$idProfessor = $professor['id'];

// Buscar alunos desse professor
$sqlAlunos = "SELECT id, nome FROM alunos WHERE professor_id = ? ORDER BY nome ASC";
$stmtAlunos = $conn->prepare($sqlAlunos);
$stmtAlunos->execute([$idProfessor]);
$alunos = $stmtAlunos->fetchAll(PDO::FETCH_ASSOC);

// Salvar aula
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $alunoId = $_POST['aluno_id'];
    $data = $_POST['data'];
    $horaInicio = $_POST['hora_inicio'];
    $duracao = $_POST['duracao'];
    $tipo = $_POST['tipo'];
    $observacao = $_POST['observacao'];

    $sql = "
        INSERT INTO aulas 
        (data, hora_inicio, duracao, observacao, tipo, professor_id, aluno_id)
        VALUES 
        (?, ?, ?, ?, ?, ?, ?)
    ";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        $data,
        $horaInicio,
        $duracao,
        $observacao,
        $tipo,
        $idProfessor,
        $alunoId
    ]);

    header("Location: agenda.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Agendar Aula</title>
</head>
<body>

<h2>Agendar uma Aula</h2>

<form method="post">

    <label>Buscar aluno:</label><br>
    <input type="text" id="buscarAluno" placeholder="Digite o nome do aluno..." onkeyup="filtrarAlunos()" autocomplete="off">

    <div id="listaAlunos"></div>

    <input type="hidden" name="aluno_id" id="alunoSelecionado" required>

    <br><br>

    <label>Data da aula:</label><br>
    <input type="date" name="data" required>

    <br><br>

    <label>Horário:</label><br>
    <input type="time" name="hora_inicio" required>

    <br><br>

    <label>Duração em minutos:</label><br>
    <input type="number" name="duracao" required>

    <br><br>

    <label>Tipo de aula:</label><br>
    <select name="tipo" required>
        <option value="">Selecione</option>
        <option value="PRESENCIAL">Presencial</option>
        <option value="ONLINE">Online</option>
    </select>

    <br><br>

    <label>Observação:</label><br>
    <textarea name="observacao" rows="4"></textarea>

    <br><br>

    <button type="submit">Salvar aula</button>

</form>

<br>

<a href="agenda.php">Voltar para agenda</a>

<script>
const alunos = [
    <?php foreach ($alunos as $aluno): ?>{
            id: <?= $aluno['id'] ?>,
            nome: "<?= addslashes($aluno['nome']) ?>"
        }
    <?php endforeach; ?>
];

function filtrarAlunos() {
    let textoDigitado = document.getElementById("buscarAluno").value.toLowerCase();
    let lista = document.getElementById("listaAlunos");

    lista.innerHTML = "";
    document.getElementById("alunoSelecionado").value = "";

    if (textoDigitado.length === 0) {
        return;
    }

    alunos.forEach(function(aluno) {
        if (aluno.nome.toLowerCase().includes(textoDigitado)) {
            let item = document.createElement("div");

            item.textContent = aluno.nome;
            item.style.cursor = "pointer";
            item.style.padding = "6px";
            item.style.border = "1px solid #ccc";
            item.style.width = "220px";
            item.style.marginTop = "2px";

            item.onclick = function() {
                document.getElementById("buscarAluno").value = aluno.nome;
                document.getElementById("alunoSelecionado").value = aluno.id;
                lista.innerHTML = "";
            };

            lista.appendChild(item);
        }
    });
}
</script>

</body>
</html>