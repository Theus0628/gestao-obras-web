<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel do Usuário</title>
    <link rel="shortcut icon" href="favicon.ico" type="">
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/x-icon" href="favicon.ico">
</head>
<body>
    <div class="page-container" style="max-width: 600px;">
        <h2>Bem-vindo, <strong><?= $_SESSION['usuario'] ?></strong>!</h2>
        <ul class="menu-links">
            <li><a href="cadastro_obra.php">Cadastrar Obra</a></li>
            <li><a href="cadastrar_etapa.php">Cadastrar Etapas</a></li>
            <li><a href="cadastrar_material.php">Cadastrar Materiais</a></li>
            <li><a href="listar_obras.php">Minhas Obras</a></li>
            <li><a href="listar_materiais.php">Listar Materiais</a></li>
            <li><a href="financeiro.php">Financeiro</a></li>
            <li><a href="logout.php">Sair</a></li>
            <li><a href="calcular_preco.php">Calcular Preço Final</a></li>
        </ul>
    </div>
</body>
</html>



