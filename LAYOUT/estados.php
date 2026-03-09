<?php

session_start();
include 'connection.php';

if (!isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit();
}
$sql = "
    SELECT 
        r.address,
        r.parkingspace_qt,
        r.area,
        r.toilet_qt,
        r.rooms_qt,
        r.value,
        t.name AS tipo
FROM realty r
JOIN realtytype t ON r.realTytypeId = t.id
";
$resultado = $conn->query($sql);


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
    </header>
    <main class="mt-5">
        <h1>Gerir Estados</h1>
        <section class="mt-5 p-5">
            <?php if ($resultado->num_rows > 0): ?>
                <div class="bg-primary fs-1 py-4 pe-5 d-flex align-items-center justify-content-end text-white w-25 m-0 rounded-bottom-right">
                    Imóveis a venda:
                </div>
                <div class="container d-flex align-items-center justify-content-between mt-4">
                    <!-- Card : Início -->
                    <?php while ($imovel = $resultado->fetch_assoc()): ?>
                        <div>
                            <div>
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <h4>Nenhum Estado encontrado.</h4>
                    <h5>Adicione um Estado:</h5>
                    <form method="POST" class="d-flex flex-column col-3 p-3 border rounded-3 border-1 border-dark card-add-estado">
                        <label for="nome_estado">nome:</label>
                        <input type="text" id="nome_estado" class="form-control" name="nome_estado">
                        <label for="sigla_estado">Sigla Estado:</label>
                        <input type="text" id="sigla_estado" class="form-control"  maxlength="2" name="sigla_estado">
                    </form>
                <?php endif; ?>
    </main>
    <script src="assets/js/bootstrap.min.js"></script>
    <style>
        main {
            height: 80vh;
        }

        .card-add-estado {
            height: 30vh;
            width: 35vh;
            overflow: hidden;
            overflow-y: scroll;
        }
    </style>
</body>

</html>