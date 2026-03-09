<?php

session_start();
include 'connection.php';
$_SESSION['tabela'] = 'realty';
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
    $comodidades = $_POST['comodidades'] ?? '';
    $valor = $_POST['valor'] ?? '';
    $foto = $_POST['foto'] ?? '';
    $galeria = $_POST['galeria'] ?? '';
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
        'comodidades',
        'valor',
        'foto',
        'galeria',
        'observacoes'
    ];

    foreach ($campos as $campo) {
        if (empty($dados[$campo])) {
            $mensagem = "Preencha os campos corretamente";
            exit();
        }
    }

    $sql = "INSERT INTO realty (address, offer_type, rooms_qt, toilet_qt, suite_qt, parkingspace_qt, value, comments, stateId, neighborhoodId, realtyTypeId, area) VALUES ('$rua','$tipo_anuncio','$rooms_qt','$toilet_qt','$suite_qt','$parkingspace_qt','$valor','$observacoes', $stateId $neighbohoodId, $realtyTypeId, $area";
    $resultado = $conn->query($sql);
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
    <main class="mt-5">
        <h1>Gerir imóveis</h1>
        <?php if (!empty($mensagem)): ?>
            <p><?= $mensagem ?></p>
        <?php endif; ?>
        <section class="mt-5 p-5">
            <?php if ($resultado->num_rows > 0): ?>
                <div class="bg-primary fs-1 py-4 pe-5 d-flex align-items-center justify-content-end text-white w-25 m-0 rounded-bottom-right">
                    Imóveis a venda:
                </div>
                <div class="container d-flex align-items-center justify-content-between mt-4">
                    <!-- Card : Início -->
                    <h5>Adicione um imóvel:</h5>
                    <form method="POST" class="d-flex flex-column col-3 p-3 border rounded-3 border-1 border-dark card-add-imovel">
                        <!-- endereço -->

                        <label for="rua">rua</label>
                        <input type="text" name="rua" id="rua" class="form-control">
                        <label for="numero">numero</label>
                        <input type="text" name="numero" id="numero" class="form-control">
                        <label for="complemento">complemento</label>
                        <input type="text" name="complemento" id="complemento" class="form-control">

                        <!--  tipo de anuncio -->

                        <label for="tipo_anuncio">aluguel</label>
                        <select name="tipo_anuncio" id="tipo_anuncio" class="form-select">
                            <option value="">Selecione uma oppcao</option>
                            <option value="aluguel">Aluguel</option>
                            <option value="venda">Venda</option>
                        </select>

                        <!--  localização -->

                        <label for="estado">estado (UF)</label>
                        <select name="estado" id="estado" class="form-select">
                            <option value="" selected disabled>Selecione um estado</option>
                        </select>
                        <label for="cidade">cidade</label>
                        <select name="cidade" id="cidade" class="form-select">
                            <option value="" selected disabled>Selecione uma cidade</option>
                        </select>
                        <label for="bairro">bairro</label>
                        <select name="bairro" id="bairro" class="form-select">
                            <option value="" selected disabled>Selecione um bairro</option>
                        </select>
                        <label for="tipo_imovel">Tipo de imóvel</label>
                        <select name="tipo_imovel" id="tipo_imovel" class="form-select">
                            <option value="" selected disabled>Selecione um Tipo de Imóvel</option>
                        </select>


                        <!--  informacoes do imovel -->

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




                        <label for="comodidades">Comodidades</label>
                        <input type="text" id="comodidades" name="comodidades" class="form-control">
                        <label for="valor">Valor</label>
                        <input type="number" id="valor" name="valor" class="form-control">
                        <label for="foto">Foto de capa</label>
                        <input type="file" name="foto" id="foto" class="form-control">
                        <label for="galeria">galeria de fotos</label>
                        <input type="file" name="galeria" id="galeria" class="form-control">

                        <label for="observacoes">observacoes</label>
                        <textarea name="observacoes" id="observacoes" class="form-control"></textarea>
                        <button type="submit" class="btn btn-info">cadastrar</button>
                    </form>
                </div>
                <div class="container d-flex align-items-center justify-content-between mt-4">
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
                </div>
            <?php else: ?>
                <h4>Nenhum imóvel encontrado.</h4>
                <h5>Adicione um imóvel:</h5>
                <form method="POST" class="d-flex flex-column col-3 p-3 border rounded-3 border-1 border-dark card-add-imovel">
                    <!-- endereço -->

                    <label for="rua">rua</label>
                    <input type="text" name="rua" id="rua" class="form-control">
                    <label for="numero">numero</label>
                    <input type="text" name="numero" id="numero" class="form-control">
                    <label for="complemento">complemento</label>
                    <input type="text" name="complemento" id="complemento" class="form-control">

                    <!--  tipo de anuncio -->

                    <label for="tipo_anuncio">aluguel</label>
                    <select name="tipo_anuncio" id="tipo_anuncio" class="form-select">
                        <option value="">Selecione uma oppcao</option>
                        <option value="aluguel">Aluguel</option>
                        <option value="venda">Venda</option>
                    </select>

                    <!--  localização -->

                    <label for="estado">estado (UF)</label>
                    <select name="estado" id="estado" class="form-select">
                        <option value="" selected disabled>Selecione um estado</option>
                    </select>
                    <label for="cidade">cidade</label>
                    <select name="cidade" id="cidade" class="form-select">
                        <option value="" selected disabled>Selecione uma cidade</option>
                    </select>
                    <label for="bairro">bairro</label>
                    <select name="bairro" id="bairro" class="form-select">
                        <option value="" selected disabled>Selecione um bairro</option>
                    </select>
                    <label for="comodidades">Comodidades</label>
                    <select name="comodidade" id="comodidade" class="form-select">
                        <option value="" selected disabled>Selecione uma comodidade</option>
                    </select>
                    <label for="tipo_imovel">Tipo de imóvel</label>
                    <select name="tipo_imovel" id="tipo_imovel" class="form-select">
                        <option value="" selected disabled>Selecione um Tipo de Imóvel</option>
                    </select>


                    <!--  informacoes do imovel -->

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

                    <label for="comodidades">Comodidades</label>
                    <input type="text" id="comodidades" name="comodidades" class="form-control">
                    <label for="valor">Valor</label>
                    <input type="number" id="valor" name="valor" class="form-control">
                    <label for="foto">Foto de capa</label>
                    <input type="file" name="foto" id="foto" class="form-control">
                    <label for="galeria">galeria de capa</label>
                    <input type="file" name="galeria" id="galeria" class="form-control">

                    <label for="observacoes">observacoes</label>
                    <textarea name="observacoes" id="observacoes" class="form-control"></textarea>
                    <button type="submit" class="btn btn-info">cadastrar</button>
                </form>
            <?php endif; ?>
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