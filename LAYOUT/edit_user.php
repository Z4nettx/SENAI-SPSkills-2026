<?php
session_start();
include 'connection.php';

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit();
}
if (isset($_GET['id'])) {
    $user_id = $_GET['id'];

    $buscar = "SELECT * from usuario WHERE id=$user_id";
    $resultado_busca = $conn->query($buscar);

    if ($_POST) {
        $username = $_POST['email'] ?? '';
        $senha = $_POST['senha'] ?? '';
        $confirmSenha = $_POST['confirmSenha'] ?? '';

        if (empty($username) || empty($senha) || empty($confirmSenha)) {
            echo "Dados inválidos, tente novamente.";
            exit();
        } else if ($confirmSenha != $senha) {
            echo "As senhas não correspondem. Tente novamente.";
            exit();
        } else {
            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
            $sql = "UPDATE usuario SET username='$username', password='$senhaHash' WHERE id=$user_id";
            $conn->query($sql);

            header('Location: usuarios.php');
            exit();
        }
    }
} else {
    echo "Erro ao pegar ID";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <!-- <header class="position-fixed top-0 z-3 w-100">
        <section class="py-1 bg-dark">
            <div class="container d-flex align-items-center justify-content-end gap-5 text-light">
                <span>+55 11 9999 88888</span>
                <span>nfo@wsbrasil.com.br</span>
                <span><img style="height: 20px" src="assets/img/facebook.png" alt="Logo facebook"></span>
                <span><img style="height: 20px" src="assets/img/instagram.png" alt="Logo instagram"></span>
                <span><img style="height: 20px" src="assets/img/linkedin.png" alt="Logo linkedin"></span>
            </div>
        </section>
        <section class="py-3 bg-light border-bottom border-primary-subtle">
            <div class="container d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-1">
                    <img class="h-100 invert-1" src="assets/img/logo.svg" alt="">
                    <p style="line-height: 1" class="alternative-font fs-2 fw-bold m-0">Imobiliária <br /> WSBrasil
                    </p>
                </div>
                <nav class="d-flex align-items-center gap-5">
                    <a class="text-decoration-none text-dark" href="imoveis.php">Gerir Imóveis</a>
                    <a class="text-decoration-none text-dark" href="usuarios.php">Gerir Usuários</a>
                    <a class="text-decoration-none text-dark" href="estados.php">Gerir Estados</a>
                    <a class="text-decoration-none text-dark" href="comodidades.php">Gerir Comodidades</a>
                    <a class="text-decoration-none text-dark" href="contact.php">Contato de usuário</a>
                    <div class="d-flex align-items-center gap-3">
                        <a class="text-decoration-none text-white btn px-3 py-2 btn-primary rounded-0 rounded-bottom-right rounded-top-left">
                            Contato
                        </a>
                        <?php if (isset($_SESSION['usuario'])): ?>
                            <a class="text-decoration-none text-white btn px-4 py-2 btn-danger rounded-0 rounded-bottom-right rounded-top-left" href="logout.php">
                                Logout
                            </a>
                        <?php else: ?>
                            <a class="text-decoration-none text-white btn px-4 py-2 btn-primary rounded-0 rounded-bottom-right rounded-top-left" href="login.php">
                                Login
                            </a>
                        <?php endif; ?>
                    </div>
                </nav>
            </div>
        </section>
    </header>  -->
    <main class="mt-5 pt-5">
        <?php while ($usuario = $resultado_busca->fetch_assoc()): ?>
        <div class="container mt-5 pt-5">
            <h1 class="text-primary mb-5">Edite o usuário <?= $usuario['id'] ?></h1>
            <div class="w-100 d-flex align-items-center justify-content-center">
                <!-- Formulário de Login -->
                <form method="POST" class="border-dark-subtle border w-50 p-5 d-flex flex-column align-items-center justify-content-center gap-5 rounded rounded-3">
                    <span class="fs-1 fw-bold text-info">EDITAR USUARIO</span>
                    <div class="d-flex flex-column w-100 gap-3">
                        <!-- Inserir Email -->
                        <div class="form-floating w-100">
                            <input type="Email" class="form-control" name="email" id="email" placeholder="Email" value="<?= $usuario['username'] ?>">
                            <label>Email</label>
                        </div>
                        <!-- Inserir Senha -->
                        <div class="form-floating w-100">
                            <input type="password" class="form-control" name="senha" id="senha" placeholder="Senha">
                            <label>Senha</label>
                        </div>
                        <div class="form-floating w-100">
                            <input type="password" class="form-control" name="confirmSenha" id="confirmSenha" placeholder="Senha">
                            <label>Confirme a senha</label>
                        </div>
                    </div>
                    <button type="submit" class="mt-5 btn btn-info text-light px-5 py-3 fs-5">Salvar Informações</button>
                </form>
            </div>
        </div>
        <?php endwhile; ?>
    </main>
    <script src="assets/js/bootstrap.min.js"></script>
</body>

</html>