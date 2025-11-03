<?php
require_once '../banco-de-dados/db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM tarefas WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $id);
    if ($stmt->execute()) {
        echo "
        <div class='mensagem-sucesso'>
        <p>Tarefa excluída com sucesso!</p>
        </div>";
    } else {
        echo "<p>Erro ao excluir: " . $conn->error . "</p>";
    }
}
$sql = "SELECT t.id, t.descricao, u.nome as usuario FROM tarefas t JOIN usuarios u ON t.fk_usuario = u.id";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Excluir Tarefa</title>
    <link rel="stylesheet" href="../styles.css">
    <link rel="stylesheet" href="../reset.css">
</head>

<body>
    <h1>Excluir Tarefa</h1>
    <br><br>
    <table border="1" style="margin:auto;">
        <tr>
            <th>ID</th>
            <th>Descrição</th>
            <th>Usuário</th>
            <th>Ação</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['descricao']) ?></td>
                <td><?= htmlspecialchars($row['usuario']) ?></td>
                <td><a href="?id=<?= $row['id'] ?>" onclick="return confirm('Tem certeza que deseja excluir esta tarefa?')">Excluir</a></td>
            </tr>
        <?php endwhile; ?>
    </table>
    <div class="voltar-link">
        <a href="../index.php">Voltar</a>
    </div>
</body>

</html>