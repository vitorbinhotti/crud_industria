<?php
require_once '../banco-de-dados/db.php';

$usuarios = $conn->query("SELECT id, nome FROM usuarios");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $descricao = $_POST['descricao'];
    $setor = $_POST['setor'];
    $prioridade = $_POST['prioridade'];
    $status = $_POST['status'];
    $fk_usuario = $_POST['fk_usuario'];

    $sql = "INSERT INTO tarefas (descricao, setor, prioridade, status, fk_usuario) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ssssi', $descricao, $setor, $prioridade, $status, $fk_usuario);
    if ($stmt->execute()) {
        echo "
        <div class='mensagem-sucesso'>
        <p>Tarefa cadastrada com sucesso!</p>
        </div>";
    } else {
        echo "<p>Erro ao cadastrar: " . $conn->error . "</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Cadastrar Tarefa</title>
    <link rel="stylesheet" href="../styles.css">
    <link rel="stylesheet" href="../reset.css">
</head>

<body>
    <h1>Cadastrar Tarefa</h1>
    <br><br>
    <div class="create-form">
        <form method="post">
            <input type="text" name="descricao" placeholder="Descrição" required><br>
            <input type="text" name="setor" placeholder="Setor" required><br>
            <select name="prioridade" required>
                <option value="Baixa">Baixa</option>
                <option value="média">Média</option>
                <option value="Alta">Alta</option>
            </select><br>
            <select name="status" required>
                <option value="A fazer">A fazer</option>
                <option value="Fazendo">Fazendo</option>
                <option value="Pronto">Pronto</option>
            </select><br>
            <select name="fk_usuario" required>
                <option value="">Selecione o usuário</option>
                <?php while($u = $usuarios->fetch_assoc()): ?>
                    <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['nome']) ?></option>
                <?php endwhile; ?>
            </select><br>
            <button type="submit">Cadastrar</button>
        </form>
    </div>
    <div class="voltar-link">
        <a href="../index.php">Voltar</a>
    </div>
</body>

</html>