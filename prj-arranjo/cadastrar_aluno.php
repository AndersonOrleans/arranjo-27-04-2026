<?php
session_start();

require_once "conexao.php";
require_once "EStatusPagamento.php";
require_once "ENivel.php";

if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'PROFESSOR') {
    header("Location: login.php");
    exit;
}

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];
    $data_nascimento = $_POST['data_nascimento'];
    $nivel = ENivel::from($_POST['nivel'])->value;
    $quantidade_aulas_disponiveis = $_POST['quantidade_aulas_disponiveis'];
    $quantidade_aulas_ministradas = $_POST['quantidade_aulas_ministradas'];
    $mensalidade = $_POST['mensalidade'];
    $status = 1;
    $status_pagamento = EStatusPagamento::from($_POST['status_pagamento'])->value;

    $usuario_id = $_SESSION['id_usuario'];

    $sqlProf = "SELECT id FROM professores WHERE usuario_id = :usuario_id";
    $stmtProf = $conn->prepare($sqlProf);
    $stmtProf->bindValue(":usuario_id", $usuario_id);
    $stmtProf->execute();
    $professor = $stmtProf->fetch(PDO::FETCH_ASSOC);

    if (!$professor) {
        $mensagem = "Professor não encontrado.";
    } else {
        $professor_id = $professor['id'];

        $sql = "INSERT INTO alunos (
                    nome,
                    email,
                    telefone,
                    data_nascimento,
                    nivel,
                    quantidade_aulas_disponiveis,
                    quantidade_aulas_ministradas,
                    mensalidade,
                    status,
                    status_pagamento,
                    professor_id
                ) VALUES (
                    :nome,
                    :email,
                    :telefone,
                    :data_nascimento,
                    :nivel,
                    :quantidade_aulas_disponiveis,
                    :quantidade_aulas_ministradas,
                    :mensalidade,
                    :status,
                    :status_pagamento,
                    :professor_id
                )";

        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":nome", $nome);
        $stmt->bindValue(":email", $email);
        $stmt->bindValue(":telefone", $telefone);
        $stmt->bindValue(":data_nascimento", $data_nascimento);
        $stmt->bindValue(":nivel", $nivel);
        $stmt->bindValue(":quantidade_aulas_disponiveis", $quantidade_aulas_disponiveis);
        $stmt->bindValue(":quantidade_aulas_ministradas", $quantidade_aulas_ministradas);
        $stmt->bindValue(":mensalidade", $mensalidade);
        $stmt->bindValue(":status", $status);
        $stmt->bindValue(":status_pagamento", $status_pagamento);
        $stmt->bindValue(":professor_id", $professor_id);
        $stmt->execute();

        $mensagem = "Aluno cadastrado com sucesso!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Aluno</title>
    <link rel="stylesheet" href="style-cadastrar-aluno.css">
</head>
<body>

<div class="container">
    <h2>Cadastrar Aluno(a)</h2>

    <?php if (!empty($mensagem)) { ?>
        <p class="mensagem"><?= $mensagem; ?></p>
    <?php } ?>

    <form method="POST">

        <div class="form-group">
            <label>Nome:</label>
            <input type="text" name="nome" required>
        </div>

        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email">
        </div>

        <div class="form-group">
            <label>Telefone:</label>
            <input type="text" name="telefone">
        </div>

        <div class="form-group">
            <label>Data de Nascimento:</label>
            <input type="date" name="data_nascimento">
        </div>

        <div class="form-group">
            <label>Nível:</label>
            <select name="nivel" required>
                <option value="">Selecione</option>
                <option value="INICIANTE">Iniciante</option>
                <option value="INTERMEDIARIO">Intermediário</option>
                <option value="AVANCADO">Avançado</option>
                <option value="PROFISSIONAL">Profissional</option>
            </select>
        </div>

        <div class="form-group">
            <label>Quantidade de Aulas Disponíveis:</label>
            <input type="number" name="quantidade_aulas_disponiveis" min="0" required>
        </div>

        <div class="form-group">
            <label>Quantidade de Aulas Ministradas:</label>
            <input type="number" name="quantidade_aulas_ministradas" min="0" required>
        </div>

        <div class="form-group">
            <label>Mensalidade:</label>
            <input type="number" name="mensalidade" step="1" min="0" required>
        </div>

        <div class="form-group">
            <label>Status do Pagamento:</label>
            <select name="status_pagamento" required>
                <option value="">Selecione</option>
                <option value="PAGO">Pago</option>
                <option value="PENDENTE">Pendente</option>
                <option value="ATRASADO">Atrasado</option>
            </select>
        </div>

        <button type="submit">Cadastrar</button>

    </form>

    <a href="painel_professor.php" class="voltar">Voltar</a>
</div>

</body>
</html>