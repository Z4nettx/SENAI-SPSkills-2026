<?php
session_start();
include 'connection.php';

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit();
}
$sql = "SELECT * from usuario";
$result = $conn->query($sql);
$_SESSION['tabela'] = 'user';


if ($_POST) {
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';
    $confirmSenha = $_POST['confirmSenha'] ?? '';

    if (empty($email) || empty($senha) || empty($confirmSenha)) {
        echo "Preencha todos os campos corretamente";
        exit();
    } else if ($senha != $confirmSenha) {
        echo "As senhas não correspondem";
    } else {
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
        $sql = "INSERT INTO usuario (username, password, registration_date) VALUES ('$email', '$senhaHash', NOW())";
        $conn->query($sql);

        header('Location: user.php');
        exit();
    }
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
    <header class="position-fixed top-0 z-3 w-100">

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
                    <a class="text-decoration-none text-dark" href="realty.php">Gerir Imóveis</a>
                    <a class="text-decoration-none text-dark" href="user.php">Gerir Usuários</a>
                    <a class="text-decoration-none text-dark" href="state.php">Gerir Estados</a>
                    <a class="text-decoration-none text-dark" href="amenity.php">Gerir Comodidades</a>
                    <a class="text-decoration-none text-dark" href="city.php">Gerir Cidades</a>
                    <a class="text-decoration-none text-dark" href="neighborhood.php">Gerir Bairros</a>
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
    </header>
    <main>
        <div class="container-principal">
            <div class="container-fluid d-flex">
                <div>
                    <h1>Cadastre um usuário:</h1>
                    <form method="post">
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email">
                        <label for="senha">senha:</label>
                        <input type="password" id="senha" name="senha">
                        <label for="confirmSenha">confirmar senha:</label>
                        <input type="password" id="confirmSenha" name="confirmSenha">
                        <button type="submit" class="btn btn-info">cadastrar</button>
                    </form>
                </div>
            </div>
            <div class="container-fluid d-flex flex-column p-5">
                <h1 class="text-dark">Usuários do sistema:</h1>

                <table class="table table-bordered border-dark">
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Email</th>
                        <th scope="col">Data de registro</th>
                        <th scope="col">Último login</th>
                        <th scope="col">Ações</th>
                    </tr>
                    <?php while ($usuario = $result->fetch_assoc()): ?>
                        <tr>
                            <td scope="row"><?= $usuario['id'] ?></td>
                            <td scope="row"><?= $usuario['username'] ?></td>
                            <td scope="row"><?= $usuario['registration_date'] ?></td>
                            <td scope="row"><?= $usuario['last_login_date'] ?></td>
                            <td scope="row">
                                <span class="d-flex w-100 justify-content-around">
                                    <a href="edit_user.php?id=<?= $usuario['id'] ?>">
                                        <p>Editar</p>
                                    </a>
                                    <a href="delete_user.php?id=<?= $usuario['id'] ?>">
                                        <p>Excluir</p>
                                    </a>
                                </span>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </table>


            </div>

        </div>
    </main>
    <style>
        main {
            height: 75vh;
            width: 100vw;
            display: flex;
        }

        .container-principal {
            height: 100%;
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            align-content: center;
        }

        .container-principal .container-fluid {
            height: 100%;
            width: 50%;
            align-items: center;
            justify-content: center;
        }

        .container-principal .container-fluid:has(form) {
            width: 30%;
            height: 100%;
        }
    </style>
</body>

</html>