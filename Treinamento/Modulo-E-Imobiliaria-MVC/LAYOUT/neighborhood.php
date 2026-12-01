<?php

session_start();
include 'connection.php';

$mensagem = "";
$_SESSION['tabela'] = 'neighborhood';
if (!isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit();
}
if ($_POST) {
    $neighborhood_name = $_POST['neighborhood_name'] ?? '';

    if (empty($neighborhood_name)) {
        $mensagem = "Preencha os campos corretamente";
        exit();
    }


    $sql = "INSERT INTO neighborhood (name) VALUES ('$neighborhood_name')";
    $conn->query($sql);

    $mensagem = "Bairro cadastrado com sucesso";
}


$sql_select = "SELECT * from neighborhood";
$resultado = $conn->query($sql_select);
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
    <main style="margin-top: 150px;">
        <h1>Gerir bairros</h1>
        <?php if (!empty($mensagem)): ?>
            <p><?= $mensagem ?></p>
        <?php endif; ?>
        <section class="mt-5 p-5">
            <?php if ($resultado->num_rows > 0): ?>
                <div class="bg-primary fs-1 py-4 pe-5 d-flex align-items-center justify-content-end text-white w-25 m-0 rounded-bottom-right">
                    Bairros:
                </div>
                <div class="container align-items-center justify-content-between mt-4">
                    <!-- Card : Início -->

                    <table class="table table-bordered border-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Ações</th>
                        </tr>
                        <?php while ($neighborhood = $resultado->fetch_assoc()): ?>
                            <tr>

                                <td><?= $neighborhood['id'] ?></td>
                                <td><?= $neighborhood['name'] ?></td>
                                <td>
                                    <a href="edit_neighborhood.php?id=<?= $neighborhood['id'] ?>">
                                        <p>Editar</p>
                                    </a>
                                    <a href="delete.php?id=<?= $neighborhood['id'] ?>">
                                        <p>Excluir</p>
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </table>

                    <div class="container d-flex align-items-center justify-content-between mt-4">

                        <form method="POST" class="d-flex flex-column col-3 p-3 border rounded-3 border-1 border-dark card-add-comodidade">
                            <h5>Adicione um bairro</h5>
                            <label for="neighborhood_name">Bairro:</label>
                            <input type="text" id="neighborhood_name" name="neighborhood_name">
                            <button type="submit" class="btn btn-info">cadastrar</button>
                        </form>
                    </div>
                <?php else: ?>
                    <h4>Nenhum bairro encontrado.</h4>

                    <form method="POST" class="d-flex flex-column col-3 p-3 border rounded-3 border-1 border-dark card-add-comodidade">
                        <h5>Adicione um bairro</h5>
                        <label for="neighborhood_name">Bairro:</label>
                        <input type="text" id="neighborhood_name" name="neighborhood_name">
                        <button type="submit" class="btn btn-info">cadastrar</button>
                    </form>
                <?php endif; ?>
    </main>
    <script src="assets/js/bootstrap.min.js"></script>
    <style>
        main {
            height: 80vh;
        }

        .card-add-comodidade {
            height: 50vh;
            width: 35vh;
            overflow: hidden;
            overflow-y: scroll;
        }
    </style>
</body>

</html>