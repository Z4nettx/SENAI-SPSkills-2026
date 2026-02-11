<?php 

session_start();

if (isset($_SESSION['usuario'])) { // pega o id da sessão do usuario, e estiver logado, vai para o menu
    header('Location: index.php'); // manda pro menu
    exit();
}

$mensagem_erro = "";

if ($_POST) {
    include 'connection.php';

    $nome_digitado = $_POST['nome'];
    $senha_digitada = $_POST['senha'];

    $sql = "SELECT * FROM USUARIOS WHERE nome='$nome_digitado' AND senha='$senha_digitada'";

    $resultado = $conn->query($sql); // executa a consulta de usuário no banco

    // Se encontrou o usuário
    if ($resultado->num_rows > 0) { // se tiver uma linha, encontrou o usuário
        $dados_usuario = $resultado->fetch_assoc(); // transforma o resultado em um array
        $_SESSION['usuario'] = $dados_usuario;
        header("Location: index.php");
        exit();
    } else {
        $mensagem_erro = "Usuário ou senha inválidos";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistema Pizzaria</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-page">
    <div class="login-container">
        <h1>Sistema Pizzaria</h1>
        <form method="post">
            <div class="form-group">
                <label>Usuário:</label>
                <input type="text" name="nome" required>
            </div>
            <div class="form-group">
                <label>Senha:</label>
                <input type="password" name="senha" required>
            </div>
            <button type="submit">Entrar</button>
            <?php if ($mensagem_erro): ?>
                <div class="erro"><?= $mensagem_erro ?></div>
            <?php endif; ?>
        </form>
    </div>
    <?php include 'footer.php';?>
</body>
</html>

