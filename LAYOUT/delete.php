<?php
session_start();
include 'connection.php';

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit();
}
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $tabela = $_SESSION['tabela'];
    
    $sql = "DELETE from $tabela WHERE id=$id";
    $conn->query($sql);
    
    header("Location: $tabela.php");
    exit();
}