<?php 
session_start();
include 'connection.php';
include 'funcoes_estoque.php';

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit();
}

// buscar pizzas ativas

$sql_pizzas = "SELECT * FROM pizzas WHERE ativo = 1 ORDER BY nome";
$resultado_pizzas = $conn->query($sql_pizzas);

// Ultimas 20 movimentacoes

$sql_movimentacoes = 
"SELECT m.*, p.nome as pizza_nome, u. nome as usuario_nome
FROM movimentacoes m
JOIN pizzas p ON m.pizza_id = p.id
JOIN usuarios u ON m.usuario_id = u.id
ORDER BY m.data_hora DESC LIMIT 20;
";

$resultado_movimentacoes = $conn->query($sql_movimentacoes);

$sqltotalpizzas = "SELECT COUNT(*) FROM pizzas";

$totalpizzas = $conn->query($sqltotalpizzas);

$lucro_total = 0;
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movimentações - Sistema Pizzaria</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Gerenciar Lucros</h1>
        
        <a href="index.php" class="btn">Voltar</a>
        
        <div style="background: #f9f9f9; padding: 15px; border: 1px solid #ddd; margin: 15px 0;">
            <table>
                <tr>
                    <th>Nome</th>
                    <th>Estoque Atual</th>
                    <th>Preço</th>
                    <th>Lucro Estimado</th>
                    <th>Lucro Total (Todas as vendas)</th>
                </tr>
                <?php 
                    while($pizza = $resultado_pizzas->fetch_assoc()): 
                    $pizza_id = $pizza['id'];
                    
                    // Calcular estoque atual desta pizza
                    $sql_entradas = "SELECT SUM(quantidade) as total FROM movimentacoes WHERE pizza_id = $pizza_id AND tipo = 'entrada'";
                    $entradas = $conn->query($sql_entradas)->fetch_assoc();
                    $total_entradas = $entradas['total'] ? $entradas['total'] : 0;
                    
                    $sql_saidas = "SELECT SUM(quantidade) as total FROM movimentacoes WHERE pizza_id = $pizza_id AND tipo = 'saida'";
                    $saidas = $conn->query($sql_saidas)->fetch_assoc();
                    $total_saidas = $saidas['total'] ? $saidas['total'] : 0;
                    $estoque_atual = $total_entradas - $total_saidas;

                    $sqlpreco = "SELECT nome, preco FROM pizzas WHERE id =$pizza_id";
                    $resultado_preco = $conn->query($sqlpreco)->fetch_assoc();
                    $nome_pizza = $resultado_preco['nome'];
                    $preco = $resultado_preco['preco'];
                    $lucro_estimado = $preco * $estoque_atual;

                    $lucro_total = $lucro_total + $lucro_estimado;
                ?>
                <tr>
                    <td><?= $nome_pizza ?></td>
                    <td><?= $estoque_atual ?></td>
                    <td><?= $preco ?></td>
                    <td><?= $lucro_estimado ?></td>
                    <?php endwhile;?>
                    <td rowspan="2"><?= $lucro_total ?></td>
                </tr>
                
        
        </table>
        <div style="text-align: center; margin-top: 15px;">
            <a href="historico.php" class="btn">Histórico Completo</a>
        </div>
    </div>
</div>
</div>
</body>
<?php include 'footer.php';?>
</html>






