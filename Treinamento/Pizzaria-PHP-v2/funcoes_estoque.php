<?php 

function getPizzasEstoqueBaixo($conn) {
    // busca todas as pizzas
    $sql = "SELECT * FROM pizzas WHERE ativo = 1";
    $resultado = $conn->query($sql);

    $pizzas_estoque_baixo = array(); // ja inicia o array

    // 
    while ($pizza = $resultado->fetch_assoc()){ // pega as pizzas
        $pizza_id = $pizza['id'];


        // somar entradas
        $sql_entradas = "SELECT SUM(quantidade) as total FROM movimentacoes WHERE pizza_id = $pizza_id AND tipo = 'entrada'";
        $entradas = $conn->query($sql_entradas)->fetch_assoc(); /* retorna um array da resposta de $sql_entradas */
        $total_entradas = $entradas['total'] ? $entradas['total'] : 0; /* total tem que existir, se não existir, é 0 */

        // somar saidas

        $sql_saidas = "SELECT SUM(quantidade) as total FROM movimentacoes WHERE pizza_id = $pizza_id AND tipo = 'saida'";
        $saidas = $conn->query($sql_saidas)->fetch_assoc();
        $total_saidas = $saidas['total'] ? $saidas['total'] : 0; /* total tem que existir, se não existir, é 0 */

        // 
        $estoque_atual = $total_entradas - $total_saidas;

        if ($estoque_atual <= $pizza['estoque_minimo']) {
            $pizza['estoque_atual'] = $estoque_atual; // cria uma linha dentro do array
            $pizzas_estoque_baixo[] = $pizza; // coloca a pizza em questão no array de estoque baixo
        }

    }
    return $pizzas_estoque_baixo; // volte para onde você me chamou, com esse parametro aqui em mãos
}
function gerarAlertaEstoque($conn) {
    $pizzas_com_estoque_baixo = getPizzasEstoqueBaixo($conn);

    if (empty($pizzas_estoque_baixo)) { // se vazio, nenhuma pizza com estoque baixo, retorna nulo
        return null;
    }

    $quantidade_pizzas = count($pizzas_com_estoque_baixo); // contar pizzas que estao com estoque baixo

    return array(
        'quantidade' => $quantidade_pizzas,
        'pizzas' => $pizzas_com_estoque_baixo,
        'mensagem' => $quantidade_pizzas . "pizza(s) com estoque baixo!"
    ); 
}
?>