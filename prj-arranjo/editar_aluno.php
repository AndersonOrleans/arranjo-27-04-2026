<?php
session_start();
require_once "conexao.php";
require_once "ENivel.php";
require_once "EStatusPagamento.php";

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

/* Busca o professor logado */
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

/* Se clicou em salvar, atualiza */
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];
    $data_nascimento = $_POST['data_nascimento'];
    $nivel = ENivel::from($_POST['nivel'])->value;
    $quantidade_aulas_disponiveis = $_POST['quantidade_aulas_disponiveis'];
    $quantidade_aulas_ministradas = $_POST['quantidade_aulas_ministradas'];
    $mensalidade = $_POST['mensalidade'];
    $status_pagamento = EStatusPagamento::from($_POST['status_pagamento'])->value;

    $sqlUpdate = "UPDATE alunos
                  SET nome = :nome,
                      email = :email,
                      telefone = :telefone,
                      data_nascimento = :data_nascimento,
                      nivel = :nivel,
                      quantidade_aulas_disponiveis = :quantidade_aulas_disponiveis,
                      quantidade_aulas_ministradas = :quantidade_aulas_ministradas,
                      mensalidade = :mensalidade,
                      status_pagamento = :status_pagamento
                  WHERE id = :id AND professor_id = :professor_id";

    $stmtUpdate = $conn->prepare($sqlUpdate);
    $stmtUpdate->bindValue(":nome", $nome);
    $stmtUpdate->bindValue(":email", $email);
    $stmtUpdate->bindValue(":telefone", $telefone);
    $stmtUpdate->bindValue(":data_nascimento", $data_nascimento);
    $stmtUpdate->bindValue(":nivel", $nivel);
    $stmtUpdate->bindValue(":quantidade_aulas_disponiveis", $quantidade_aulas_disponiveis);
    $stmtUpdate->bindValue(":quantidade_aulas_ministradas", $quantidade_aulas_ministradas);
    $stmtUpdate->bindValue(":mensalidade", $mensalidade);
    $stmtUpdate->bindValue(":status_pagamento", $status_pagamento);
    $stmtUpdate->bindValue(":id", $id);
    $stmtUpdate->bindValue(":professor_id", $professor_id);
    $stmtUpdate->execute();

    header("Location: listar_alunos.php");
    exit;
}

/* Busca os dados do aluno para preencher o formulário */
$sql = "SELECT * FROM alunos WHERE id = :id AND professor_id = :professor_id";
$stmt = $conn->prepare($sql);
$stmt->bindValue(":id", $id);
$stmt->bindValue(":professor_id", $professor_id);
$stmt->execute();
$aluno = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$aluno) {
    echo "Aluno não encontrado.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Aluno</title>
    <link rel="stylesheet" href="style-editar-aluno.css">
</head>
<body>

<div class="container">
    <h2>Editar Aluno</h2>

    <form method="POST">

        <div class="form-group">
            <label>Nome:</label>
            <input type="text" name="nome" value="<?= $aluno['nome']; ?>" required>
        </div>

        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" value="<?= $aluno['email']; ?>">
        </div>

        <div class="form-group">
            <label>Telefone:</label>
            <input type="text" name="telefone" value="<?= $aluno['telefone']; ?>">
        </div>

        <div class="form-group">
            <label>Data de Nascimento:</label>
            <input type="date" name="data_nascimento" value="<?= $aluno['data_nascimento']; ?>">
        </div>

        <div class="form-group">
            <label>Nível:</label>
            <select name="nivel" required>
                <option value="INICIANTE" <?= $aluno['nivel'] == 'INICIANTE' ? 'selected' : ''; ?>>Iniciante</option>
                <option value="INTERMEDIARIO" <?= $aluno['nivel'] == 'INTERMEDIARIO' ? 'selected' : ''; ?>>Intermediário</option>
                <option value="AVANCADO" <?= $aluno['nivel'] == 'AVANCADO' ? 'selected' : ''; ?>>Avançado</option>
                <option value="PROFISSIONAL" <?= $aluno['nivel'] == 'PROFISSIONAL' ? 'selected' : ''; ?>>Profissional</option>
            </select>
        </div>

        <div class="form-group">
            <label>Quantidade de Aulas Disponíveis:</label>
            <input type="number" name="quantidade_aulas_disponiveis" min="0" value="<?= $aluno['quantidade_aulas_disponiveis']; ?>" required>
        </div>

        <div class="form-group">
            <label>Quantidade de Aulas Ministradas:</label>
            <input type="number" name="quantidade_aulas_ministradas" min="0" value="<?= $aluno['quantidade_aulas_ministradas']; ?>" required>
        </div>

        <div class="form-group">
            <label>Mensalidade:</label>
            <input type="number" name="mensalidade" step="1" min="0" value="<?= $aluno['mensalidade']; ?>" required>
        </div>

        <div class="form-group">
            <label>Status do Pagamento:</label>
            <select name="status_pagamento" required>
                <option value="PAGO" <?= $aluno['status_pagamento'] == 'PAGO' ? 'selected' : ''; ?>>Pago</option>
                <option value="PENDENTE" <?= $aluno['status_pagamento'] == 'PENDENTE' ? 'selected' : ''; ?>>Pendente</option>
                <option value="ATRASADO" <?= $aluno['status_pagamento'] == 'ATRASADO' ? 'selected' : ''; ?>>Atrasado</option>
            </select>
        </div>

        <button type="submit">Salvar Alterações</button>
    </form>

    <a href="listar_alunos.php" class="voltar">Voltar</a>
</div>

</body>
</html>