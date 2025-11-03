<?php
require_once '../banco-de-dados/db.php';

$usuarios = $conn->query("SELECT id, nome FROM usuarios");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email']; 

    $sql = "INSERT INTO usuarios (nome, email) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ss', $nome, $email);
    if ($stmt->execute()) {
        echo "
        <div class='mensagem-sucesso'>
        <p>Usuário cadastrada com sucesso!</p>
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
    <title>Cadastrar Usuários</title>
    <link rel="stylesheet" href="../styles.css">
    <link rel="stylesheet" href="../reset.css">
</head>

<body>
    <h1>Cadastrar Usuários</h1>
    <br><br>
    <div class="create-form">
        <form method="post">
            <input type="text" name="nome" placeholder="Nome Usuário" required><br>
            <input type="email" name="email" placeholder="Email Usuário" required><br>
            <button type="submit">Cadastrar</button>
        </form>
    </div>
    <div class="voltar-link">
        <a href="../index.php">Voltar</a>
    </div>
</body>

</html>