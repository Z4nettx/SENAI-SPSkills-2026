<?php

session_start();
include 'connection.php';
$_SESSION['tabela'] = 'realty';
$mensagem = '';

if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

$sql = "SELECT * FROM state";
$states = $conn->query($sql);

$sql = "SELECT * FROM city";
$cities = $conn->query($sql);

$sql = "SELECT * FROM neighborhood";
$neighbohoods = $conn->query($sql);

$sql = "SELECT * FROM amenity";
$amenities = $conn->query($sql);

if ($_POST) {
    $rua = $_POST['rua'] ?? '';
    $numero = $_POST['numero'] ?? '';
    $complemento = $_POST['complemento'] ?? '';
    $tipo_anuncio = $_POST['tipo_anuncio'] ?? '';
    $estado = $_POST['estado'] ?? '';
    $cidade = $_POST['cidade'] ?? '';
    $bairro = $_POST['bairro'] ?? '';
    $tipo_imovel = $_POST['tipo_imovel'] ?? '';
    $parkingspace_qt = $_POST['parkingspace_qt'] ?? '';
    $rooms_qt = $_POST['rooms_qt'] ?? '';
    $suite_qt = $_POST['suite_qt'] ?? '';
    $toilet_qt = $_POST['toilet_qt'] ?? '';
    $area = $_POST['area'] ?? '';
    $comodidade = $_POST['comodidade'] ?? '';
    $valor = $_POST['valor'] ?? '';
    $observacoes = $_POST['observacoes'] ?? '';


    $dados = $_POST;
    $campos = [
        'rua',
        'numero',
        'complemento',
        'tipo_anuncio',
        'estado',
        'cidade',
        'bairro',
        'tipo_imovel',
        'parkingspace_qt',
        'rooms_qt',
        'suite_qt',
        'toilet_qt',
        'area',
        'comodidade',
        'valor',
        'observacoes'
    ];


    foreach ($campos as $campo) {
        if (empty($dados[$campo])) {
            header('Location: realty.php');
            $mensagem = "Preencha os campos corretamente";
            exit();
        }
    }

    if (empty($_FILES['fotos']['name'][0])) {
        $mensagem = "Envie pelo menos uma foto";
        exit();
    }

    $sql = "INSERT INTO realtytype (name) VALUES ('$tipo_imovel')";
    $conn->query($sql);
    $realtyTypeId = $conn->insert_id;

    $sql = "INSERT INTO realty (address, offer_type, rooms_qt, toilet_qt, suite_qt, parkingspace_qt, value, comments, stateId, neighborhoodId, realtyTypeId, area) VALUES ('$rua','$tipo_anuncio','$rooms_qt','$toilet_qt','$suite_qt','$parkingspace_qt','$valor','$observacoes', $estado, $bairro, $realtyTypeId, $area)";
    $conn->query($sql);

    $pasta = "uploads/";

    $realtyId = $conn->insert_id;

    foreach ($_FILES['fotos']['tmp_name'] as $key => $tmp_name) {
        $isThumbnail = $key == 0 ? 1 : 0;
        $nomeImagem = $_FILES['fotos']['name'][$key];
        $caminho = $pasta . $nomeImagem;

        if (move_uploaded_file($tmp_name, $caminho)) {
            $sql = "INSERT INTO images (filepath, upload_date, isThumbnail, realtyId) VALUES ('$caminho', now(), $isThumbnail, $realtyId)";
            $conn->query($sql);
        }
    }

    header("Location: realty.php");
    exit();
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
                    <a class="text-decoration-none text-dark" href="neighborhood.php">Gerir Bairros</a>
                    <a class="text-decoration-none text-dark" href="city.php">Gerir Cidades</a>
                    <a class="text-decoration-none text-dark" href="amenity.php">Gerir Comodidades</a>
                    <a class="text-decoration-none text-dark" href="contact.php">Contato de usuário</a>
                    <div class="d-flex align-items-center gap-3">
                        <a class="text-decoration-none text-white btn px-3 py-2 btn-primary rounded-0 rounded-bottom-right rounded-top-left">
                            Contato
                        </a>
                        <?php if (isset($_SESSION['user'])): ?>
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
        <h1>Gerir imóveis</h1>
        <section class="mt-5 p-5">
            <h4>Nenhum imóvel encontrado.</h4>
            <h5>Adicione um imóvel:</h5>
            <h6><?= $mensagem ?></h6>
            <form method="POST" class="d-flex flex-column col-3 p-3 border rounded-3 border-1 border-dark card-add-imovel" enctype="multipart/form-data">
                <label for="rua">rua</label>
                <input type="text" name="rua" id="rua" class="form-control">
                <label for="numero">numero</label>
                <input type="text" name="numero" id="numero" class="form-control">
                <label for="complemento">complemento</label>
                <input type="text" name="complemento" id="complemento" class="form-control">

                <label for="tipo_anuncio">Tipo de Anuncio</label>
                <select name="tipo_anuncio" id="tipo_anuncio" class="form-select">
                    <option value="">Selecione uma opcao</option>
                    <option value="aluguel">Aluguel</option>
                    <option value="venda">Venda</option>
                </select>

                <label for="estado">estado (UF)</label>
                <select name="estado" id="estado" class="form-select">
                    <option value="" selected disabled>Selecione um estado</option>
                    <?php while ($state = $states->fetch_assoc()): ?>
                        <option value="<?= $state['id'] ?>"><?= $state['name'] ?></option>
                    <?php endwhile ?>
                </select>
                <label for="cidade">cidade</label>
                <select name="cidade" id="cidade" class="form-select">
                    <option value="" selected disabled>Selecione uma cidade</option>
                    <?php while ($city = $cities->fetch_assoc()): ?>
                        <option value="<?= $city['id'] ?>"><?= $city['name'] ?></option>
                    <?php endwhile ?>
                </select>
                <label for="bairro">bairro</label>
                <select name="bairro" id="bairro" class="form-select">
                    <option value="" selected disabled>Selecione um bairro</option>
                    <?php while ($neighborhood = $neighbohoods->fetch_assoc()): ?>
                        <option value="<?= $neighborhood['id'] ?>"><?= $neighborhood['name'] ?></option>
                    <?php endwhile ?>
                </select>
                <label for="comodidade">Comodidades</label>
                <select name="comodidade" id="comodidade" class="form-select">
                    <option value="" selected disabled>Selecione uma comodidade</option>
                    <?php while ($amenity = $amenities->fetch_assoc()): ?>
                        <option value="<?= $amenity['id'] ?>"><?= $amenity['name'] ?></option>
                    <?php endwhile ?>
                </select>
                <label for="tipo_imovel">Tipo de imóvel</label>
                <input type="text" id="tipo_imovel" name="tipo_imovel" class="form-control">

                <label for="parkingspace_qt">Vagas</label>
                <input type="number" id="parkingspace_qt" name="parkingspace_qt" class="form-control">
                <label for="rooms_qt">Qunatidade de quartos</label>
                <input type="number" id="rooms_qt" name="rooms_qt" class="form-control">
                <label for="suite_qt">Qtd. Suites</label>
                <input type="number" id="suite_qt" name="suite_qt" class="form-control">
                <label for="toilet_qt">Qtd. Banheiros</label>
                <input type="number" id="toilet_qt" name="toilet_qt" class="form-control">
                <label for="area">area</label>
                <input type="number" id="area" name="area" class="form-control">

                <label for="valor">Valor</label>
                <input type="number" id="valor" name="valor" class="form-control">
                <label for="foto">Imagens</label>
                <input type="file" name="fotos[]" id="foto" multiple accept="image/*" class="form-control">

                <label for="observacoes">observacoes</label>
                <textarea name="observacoes" id="observacoes" class="form-control"></textarea>
                <button type="submit">Registrar</button>
            </form>
        </section>
    </main>
    <script src="assets/js/bootstrap.min.js"></script>
    <style>
        main {
            height: 80vh;
        }

        .card-add-imovel {
            height: 50vh;
            width: 35vh;
            overflow: hidden;
            overflow-y: scroll;
        }
    </style>
</body>

</html>