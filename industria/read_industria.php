<?php
require_once '../banco-de-dados/db.php';

$descricao = $_GET['descricao'] ?? '';
$sql = "SELECT t.*, u.nome as usuario FROM tarefas t JOIN usuarios u ON t.fk_usuario = u.id WHERE 1=1";
if ($descricao) $sql .= " AND t.descricao LIKE '%" . $conn->real_escape_string($descricao) . "%'";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Lista de Tarefas</title>
    <link rel="stylesheet" href="../styles.css">
    <link rel="stylesheet" href="../reset.css">
</head>

<body>
    <h1>Lista de Tarefas</h1>
    <br><br>
    <div class="filtro-form">
        <form method="get">
            🔎<input type="text" name="descricao" value="<?= htmlspecialchars($descricao) ?>" placeholder="Filtrar por descrição">
            <button type="submit">Filtrar</button>
            <a href="read_remedio.php">Limpar</a>
        </form>
    </div>
    <table border="1" style="margin:auto;">
        <tr>
            <th>ID</th>
            <th>Descrição</th>
            <th>Setor</th>
            <th>Prioridade</th>
            <th>Status</th>
            <th>Usuário</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['descricao']) ?></td>
                <td><?= htmlspecialchars($row['setor']) ?></td>
                <td><?= $row['prioridade'] ?></td>
                <td><?= $row['status'] ?></td>
                <td><?= htmlspecialchars($row['usuario']) ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
    <div class="voltar-link">
        <a href="../index.php">Voltar</a>
    </div>
</body>

</html>