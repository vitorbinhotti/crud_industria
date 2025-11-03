<?php
require_once '../banco-de-dados/db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $descricao = $_POST['descricao'];
        $setor = $_POST['setor'];
        $prioridade = $_POST['prioridade'];
        $status = $_POST['status'];
        $fk_usuario = $_POST['fk_usuario'];
        $sql = "UPDATE tarefas SET descricao=?, setor=?, prioridade=?, status=?, fk_usuario=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ssssii', $descricao, $setor, $prioridade, $status, $fk_usuario, $id);
        if ($stmt->execute()) {
            echo "
            <div class='mensagem-sucesso'>
            <p>Tarefa atualizada com sucesso!</p>
            </div>";
        } else {
            echo "<p>Erro ao atualizar: " . $conn->error . "</p>";
        }
    }

    $sql = "SELECT * FROM tarefas WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $tarefas = $result->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Atualizar Tarefas</title>
    <link rel="stylesheet" href="../styles.css">
    <link rel="stylesheet" href="../reset.css">
</head>

<body>
    <h1>Atualizar Tarefas</h1>
    <br><br>
    <?php if (isset($tarefas)): ?>
        <div class="update-form">
            <form METHOD="POST">
                <label>Descrição:</label>
                <input type="text" name="descricao" value="<?= htmlspecialchars($tarefas['descricao']) ?>" required><br><br>

                <label>Setor:</label>
                <input type="text" name="setor" value="<?= htmlspecialchars($tarefas['setor']) ?>" required><br><br>

                <label>Prioridade:</label>
                <select name="prioridade" required>
                    <option value="Baixa" <?= $tarefas['prioridade'] == 'Baixa' ? 'selected' : '' ?>>Baixa</option>
                    <option value="média" <?= $tarefas['prioridade'] == 'média' ? 'selected' : '' ?>>média</option>
                    <option value="Alta" <?= $tarefas['prioridade'] == 'Alta' ? 'selected' : '' ?>>Alta</option>
                </select><br><br>

                <label>Status:</label>
                <select name="status" required>
                     <option value="A fazer" <?= $tarefas['status'] == 'A fazer' ? 'selected' : '' ?>>A fazer</option>
                    <option value="Fazendo" <?= $tarefas['status'] == 'Fazendo' ? 'selected' : '' ?>>Fazendo</option>
                    <option value="Pronto" <?= $tarefas['status'] == 'Pronto' ? 'selected' : '' ?>>Pronto</option>
                </select><br><br>

                <label>Usuário:</label>
                <input type="text" name="fk_usuario" value="<?= htmlspecialchars($tarefas['fk_usuario']) ?>" required><br><br>
                <button type="submit">Salvar</button>
            </form>
        </div>
    <?php else: ?>
        <table border="1" style="margin:auto;">
            <tr>
                <th>ID</th>
                <th>Descrição</th>
                <th>Setor</th>
                <th>Prioridade</th>
                <th>Status</th>
                <th>Usuário</th>
                <th>Ação</th>
            </tr>
            <?php
            $sql = "SELECT * FROM tarefas";
            $result = $conn->query($sql);
            while ($row = $result->fetch_assoc()):
            ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['descricao'] ?></td>
                    <td><?= $row['setor'] ?></td>
                    <td><?= $row['prioridade'] ?></td>
                    <td><?= $row['status'] ?></td>
                    <td><?= $row['fk_usuario'] ?></td>
                    <td><a href="?id=<?= $row['id'] ?>">Atualizar</a></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php endif; ?>
    <br>
    <div class="voltar-link">
        <a href="../index.php">Voltar</a>
    </div>
</body>

</html>