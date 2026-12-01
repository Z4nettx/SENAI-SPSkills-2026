<?php

session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit();
}
include 'connection.php';

$pizza_id = $_GET['id'] ?? 0;

if (!$pizza_id) {
    header('Location: pizzas.php');
    exit();
}

if ($pizza_id > 0) {
    $stmt = $conn->prepare( "DELETE FROM pizzas WHERE id = ?");
    $stmt->bind_param("i", $pizza_id);
    $stmt->execute();
}

header('Location: pizzas.php');
exit();