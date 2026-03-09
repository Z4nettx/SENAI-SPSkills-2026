<?php
session_start();
include 'connection.php';

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit();
}
if (isset($_GET['id'])) {
    $user_id = $_GET['id'];

    $sql = "DELETE from usuario WHERE id=$user_id";
    $conn->query($sql);

    header('Location: usuarios.php');
    exit();
}