<?php
session_start();
include 'connection.php';

if (!isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit();
}
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sqlbuscar = "SELECT * from state WHERE id=$id";
    $result = $conn->query($sqlbuscar);
    $estado = $result->fetch_assoc();

    if ($_POST) {
        $nome_estado = $_POST['nome_estado'] ?? '';
        $sigla_estado = $_POST['sigla_estado'] ?? '';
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
    <main style="margin-top: 250px;">
        <form method="POST" class="d-flex flex-column col-3 p-3 border rounded-3 border-1 border-dark card-add-estado">
            <h5>Edite o estado "<?= $estado['name'] ?>":</h5>
            <label for="nome_estado">nome:</label>
            <input type="text" id="nome_estado" class="form-control" name="nome_estado" required>
            <label for="sigla_estado">Sigla Estado:</label>
            <input type="text" id="sigla_estado" class="form-control" maxlength="2" name="sigla_estado" required>
            <button type="submit" class="btn btn-info">cadastrar</button>
        </form>
    </main>
</body>

</html>