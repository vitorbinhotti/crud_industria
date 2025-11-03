<?php
session_start();

$conn = new mysqli('localhost', 'root', 'root', 'industria_db');
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

if (isset($_POST['nome']) && isset($_POST['email'])) {
    $nome = $conn->real_escape_string($_POST['nome']);
    $email = $conn->real_escape_string($_POST['email']);

    $sql = "SELECT * FROM usuarios WHERE nome = '$nome' AND email = '$email'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows === 1) {
        $_SESSION['logado'] = true;
    } else {
        $erro = "Usuário ou email incorretos!";
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Indústria - CRUD</title>
    <link rel="stylesheet" href="./reset.css">
    <link rel="stylesheet" href="./styles.css">
</head>

<body class="<?php echo empty($_SESSION['logado']) ? 'login-bg' : ''; ?>">
    <h1>🧑‍💼 Sistema de Indústria - CRUD</h1>

    <?php if (empty($_SESSION['logado'])): ?>
        <div class="login-card">
            <h2>Login</h2>
            <form method="post">
                <label>Nome de usuário:<br>
                    <input type="text" name="nome" required>
                </label><br><br>
                <label>Email:<br>
                    <input type="email" name="email" required>
                </label><br><br>
                <button type="submit" class="btn-entrar">Entrar</button>
            </form>
            <?php if (!empty($erro))
                echo "
                <div class='mensagem-erro'>
                    <p>$erro</p>
                </div>"; ?>
        </div>
    <?php else: ?>
        <div class="menu">
            <div class="card">
                <h2>Tarefas</h2>
                <div class="links">
                    <a href="industria/create_usuario.php">➕ Cadastrar Usuário</a>
                    <a href="industria/create_industria.php">➕ Cadastrar Tarefa</a>
                    <a href="industria/read_industria.php">📄 Listar</a>
                    <a href="industria/update_industria.php">✏️ Atualizar</a>
                    <a href="industria/delete_industria.php">🗑️ Excluir</a>
                </div>
            </div>
        </div>
        <div class="btn-sair">
            <a href="?logout=1">Sair</a>
        </div>
    <?php endif; ?>
</body>

</html>