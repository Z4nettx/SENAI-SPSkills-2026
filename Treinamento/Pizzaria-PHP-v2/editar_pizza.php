<?php 

session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit();
}

include 'connection.php';

$pizza_id = $_GET['id'] ?? 0;

$sql = "SELECT * FROM pizzas WHERE id = $pizza_id";
$resultado = $conn->query($sql);
$pizza = $resultado->fetch_assoc();

if (!$pizza) { // se não encontrou a pizza, voltar pra lista
    header('Location: pizzas.php');
    exit();
}

if (isset($_POST['update'])) {
    $nome_pizza = $_POST['nome'];
    $ingredientes_pizza = $_POST['ingredientes'];
    $preco_pizza = $_POST['preco'];
    $tamanho_pizza = $_POST['tamanho'];
    $categoria_pizza = $_POST['categoria'];
    $estoque_minimo_pizza = $_POST['estoque_minimo'];

    $sql = "UPDATE pizzas SET nome = '$nome_pizza', ingredientes = '$ingredientes_pizza', preco = $preco_pizza, tamanho = '$tamanho_pizza', categoria = '$categoria_pizza', estoque_minimo = $estoque_minimo_pizza WHERE id = $pizza_id";
    
    $conn->query($sql);

    header('Location: pizzas.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Pizza - Sistema Pizzaria</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Editar Pizza</h1>

        <form method="post">
            <div class="form-row">
                <div class="form-group">
                    <label>Nome:</label>
                    <input type="text" name="nome" required value="<?= htmlspecialchars($pizza['nome']) ?>">
                </div>
                <div class="form-group">
                    <label>Preço (R$):</label>
                    <input type="text" name="preco" step="0.01" required value="<?= $pizza['preco'] ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Tamanho:</label>
                    <select name="tamanho" required>
                        <option value="Pequena" <?= $pizza['tamanho'] == 'Pequena' ? 'selected' : '' ?>>Pequena</option>
                        <option value="Media" <?= $pizza['tamanho'] == 'Media' ? 'selected' : '' ?>>Média</option>
                        <option value="Grande" <?= $pizza['tamanho'] == 'Grande' ? 'selected' : '' ?>>Grande</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Categoria:</label>
                    <input type="text" name="categoria" required value="<?= htmlspecialchars($pizza['categoria']) ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Estoque Mínimo:</label>
                    <input type="number" name="estoque_minimo" min="0" required value="<?= $pizza['estoque_minimo'] ?>">
                </div>
                <div class="form-group">
                    <label>Ingredientes:</label>
                    <textarea name="ingredientes" required><?= htmlspecialchars($pizza['ingredientes']) ?></textarea>
                </div>
            </div>
            <button type="submit" name="update" class="btn">Atualizar</button>
            <a href="pizzas.php" class="btn">Cancelar</a>
        </form>
    </div>
</body>
<?php include 'footer.php';?>
</html>

