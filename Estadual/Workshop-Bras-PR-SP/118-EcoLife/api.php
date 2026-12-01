<?php
header("Content-Type: application/json");

// ===============================
// MOCK DATABASE (SIMULAÇÃO)
// ===============================

$products = [
    1 => ["id"=>1, "nome"=>"Polvilho Doce", "descricao"=> "Um ingrediente culinário derivado da mandioca, muito leve e finamente moído", "preco"=>10.5, "estoque" => 20, "destaque"=> true],
    2 => ["id"=>2, "nome"=>"Ora pronobis", "descricao"=> "Uma hortaliça não convencional (PANC) desidratada ou em pó, famosa pelo seu altíssimo valor nutricional", "preco"=>15.0, "estoque" => 15, "destaque"=> false],
    3=> ["id"=> 3, "nome"=> "Nozes Inteira", "descricao"=> "Oleaginosa natural, descascada, rica em gorduras saudáveis e antioxidantes", "preco"=>25.0, "estoque" => 10, "destaque"=> false],
    4=> ["id"=> 4, "nome"=> "Mix de Castanhas", "descricao"=> "Uma seleção balanceada de diferentes oleaginosas (como caju, pará, amêndoas e nozes)", "preco"=>18.0, "estoque" => 30, "destaque"=> true],
    5=> ["id"=> 5, "nome"=> "Hibisco", "descricao"=> "Flores secas da planta Hibiscus sabdariffa, muito utilizadas para infusões.", "preco"=>8.0, "estoque" => 13, "destaque"=> false],
    6=> ["id"=> 6, "nome"=> "Chá Verde", "descricao"=> "Erva produzida a partir das folhas da Camellia sinensis, conhecida por suas propriedades estimulantes","preco"=>7.5, "estoque" => 7, "destaque"=> false],
    7=> ["id"=> 7, "nome"=> "Farinha de Beterraba", "descricao"=> "Suplemento alimentar em pó obtido através da desidratação e moagem da beterraba integral", "preco"=>9.0, "estoque" => 9, "destaque"=> false],
    8=> ["id"=> 8, "nome"=> "Chá de Maracujá", "descricao"=> "Infusão feita a partir dos frutos ou folhas desidratadas do maracujá", "preco"=> 8.5, "estoque" => 32, "destaque"=> true],
    9=> ["id"=> 9, "nome"=> "Chá de Cavalinha", "descricao"=> "Erva medicinal desidratada rica em silício e compostos fenólicos", "preco"=>6.0, "estoque" => 28, "destaque"=> false],
    10=> ["id"=> 10, "nome"=> "Castanha do Pará", "descricao"=> "Semente típica da região amazônica, mundialmente conhecida por seus benefícios à saúde", "preco"=>16.0, "estoque" => 23, "destaque"=> true],
    11=> ["id"=> 11, "nome"=> "Cha de Capim Limão", "descricao"=> "Erva cidreira/capim-santo desidratado, de aroma cítrico e muito agradável", "preco"=> 4.0, "estoque" => 25, "destaque"=> false],
    12=> ["id"=> 12, "nome"=> "Castanha de Caju", "descricao"=> "Oleaginosa nativa do Brasil, levemente torrada, rica em ferro e gorduras monoinsaturadas", "preco"=> 13.0, "estoque" => 16, "destaque"=> false],
    13=> ["id"=> 13, "nome"=> "Camomila", "descricao"=> "Flores secas de camomila, uma das ervas mais antigas e utilizadas no mundo", "preco"=> 6.5, "estoque" => 17,"destaque"=> false]
];

$cartFile = "cart.json";

// inicializa carrinho se não existir
if (!file_exists($cartFile)) {
    file_put_contents($cartFile, json_encode(["itens"=>[], "total"=>0]));
}

// ===============================
// HELPERS
// ===============================

function getCart() {
    return json_decode(file_get_contents("cart.json"), true);
}

function saveCart($cart) {
    file_put_contents("cart.json", json_encode($cart));
}

function send($data, $code = 200) {
    http_response_code($code);
    echo json_encode($data);
    exit;
}

// ===============================
// REQUEST INFO
// ===============================

$method = $_SERVER['REQUEST_METHOD'];

// 1. Descobre a pasta onde o arquivo api.php está fisicamente rodando (ex: /Estadual/118_ecolife)
$basePath = implode('/', array_slice(explode('/', $_SERVER['SCRIPT_NAME']), 0, -1));

// 2. Pega o caminho da requisição digitado no navegador ou enviado pelo proxy
$requestPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// 3. Remove a pasta pai (basePath) do início do caminho, se ela estiver presente
if (str_starts_with($requestPath, $basePath)) {
    $requestPath = substr($requestPath, strlen($basePath));
}

// 4. Faz o explode na rota limpa restante (ex: "/products" vira ["", "products"])
$uri = explode('/', $requestPath);

// 5. Suas variáveis originais funcionam perfeitamente sem alteração!
$endpoint = isset($uri[1]) ? $uri[1] : null;
$id = isset($uri[2]) ? $uri[2] : null;

// ===============================
// ROUTING
// ===============================

// ===============================
// GET /api/products
// ===============================
if ($method === "GET" && $endpoint === "products" && !$id) {
    send(array_values($products));
}

// ===============================
// GET /api/products/{id}
// ===============================
if ($method === "GET" && $endpoint === "products" && $id) {
    if (isset($products[$id])) {
        send($products[$id]);
    }
    send(["message"=>"Produto não encontrado"], 404);
}

// ===============================
// GET /api/cart
// ===============================
if ($method === "GET" && $endpoint === "cart") {
    send(getCart());
}

// ===============================
// POST /api/cart
// ===============================
if ($method === "POST" && $endpoint === "cart") {

    $input = json_decode(file_get_contents("php://input"), true);

    if (!isset($input["produto_id"]) || !isset($input["quantidade"])) {
        send(["message"=>"Dados inválidos"], 422);
    }

    $produto_id = $input["produto_id"];
    $quantidade = $input["quantidade"];

    global $products;

    if (!isset($products[$produto_id])) {
        send(["message"=>"Produto não encontrado"], 404);
    }

    $cart = getCart();

    // verifica se já existe
    $found = false;

    foreach ($cart["itens"] as &$item) {
        if ($item["produto_id"] == $produto_id) {
            $item["quantidade"] += $quantidade;
            $item["subtotal"] = $item["quantidade"] * $item["preco"];
            $found = true;
        }
    }

    if (!$found) {
        $product = $products[$produto_id];
        $cart["itens"][] = [
            "produto_id"=>$produto_id,
            "nome"=>$product["nome"],
            "preco"=>$product["preco"],
            "quantidade"=>$quantidade,
            "subtotal"=>$product["preco"] * $quantidade
        ];
    }

    // recalcula total
    $cart["total"] = 0;
    foreach ($cart["itens"] as $item) {
        $cart["total"] += $item["subtotal"];
    }

    saveCart($cart);

    send($cart, 201);
}

// ===============================
// PUT /api/cart/{produto_id}
// ===============================
if ($method === "PUT" && $endpoint === "cart" && $id) {

    $input = json_decode(file_get_contents("php://input"), true);

    if (!isset($input["quantidade"])) {
        send(["message"=>"Quantidade obrigatória"], 422);
    }

    $cart = getCart();

    foreach ($cart["itens"] as &$item) {
        if ($item["produto_id"] == $id) {
            $item["quantidade"] = $input["quantidade"];
            $item["subtotal"] = $item["quantidade"] * $item["preco"];
        }
    }

    // recalcula total
    $cart["total"] = 0;
    foreach ($cart["itens"] as $item) {
        $cart["total"] += $item["subtotal"];
    }

    saveCart($cart);

    send($cart);
}

// ===============================
// DELETE /api/cart/{produto_id}
// ===============================
if ($method === "DELETE" && $endpoint === "cart" && $id) {

    $cart = getCart();

    $cart["itens"] = array_values(array_filter($cart["itens"], function($item) use ($id) {
        return $item["produto_id"] != $id;
    }));

    // recalcula
    $cart["total"] = 0;
    foreach ($cart["itens"] as $item) {
        $cart["total"] += $item["subtotal"];
    }

    saveCart($cart);

    send([
        "message" => "Produto removido",
        "cart" => $cart
    ]);
}

// ===============================
// DEFAULT
// ===============================
send(["message"=>"Endpoint não encontrado"], 404);