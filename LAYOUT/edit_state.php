<?php
session_start();
include 'connection.php';

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $buscar = "SELECT * from state WHERE id=$id";
    $resultado_busca = $conn->query($buscar);
    $mensagem = '';

    if ($_POST) {
        $nome_state = $_POST['nome_state'] ?? '';
        $sigla_state = $_POST['sigla_state'] ?? '';

        if (empty($nome_state) || empty($sigla_state)) {
            $mensagem = 'Preencha os campos corretamente';
        } else {
            $mensagem = '';
            $sql = "UPDATE state SET name = '$nome_state', acronym = '$sigla_state' WHERE id = '$id'";
            $conn->query($sql);

            header('Location: state.php');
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
    <main class="mt-5 pt-5">
        <div class="container mt-5 pt-5">
            <div class="w-100 d-flex align-items-center justify-content-center">
                <!-- Formulário de Login -->
                <form method="POST" class="d-flex flex-column col-3 p-3 border rounded-3 border-1 border-dark card-add-state">
                    <h2>Editar Estado</h2>
                    <h6><?= $mensagem ?></h6>
                    <label for="nome_state">Nome:</label>
                    <input type="text" id="nome_state" class="form-control" name="nome_state">
                    <label for="sigla_state">Sigla Estado:</label>
                    <input type="text" id="sigla_state" class="form-control" maxlength="2" name="sigla_state">
                    <button type="submit">Cadastrar</button>
                </form>
            </div>
        </div>
    </main>
    <script src="assets/js/bootstrap.min.js"></script>
</body>

</html>