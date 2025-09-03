<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION['usuario']) || !isset($_GET['id'])) {
    header("Location: listar_materiais.php");
    exit();
}

$material_id = intval($_GET['id']);
$email = $_SESSION['usuario'];

// Verifica se o material pertence ao usuário logado
$sql = "
    SELECT m.id
    FROM materiais m
    JOIN etapas e ON m.etapa_id = e.id
    JOIN obras o ON e.obra_id = o.id
    JOIN usuarios u ON o.usuario_id = u.id
    WHERE m.id = $material_id AND u.email = '$email'
";
$res = $conexao->query($sql);

if ($res->num_rows > 0) {
    $conexao->query("DELETE FROM materiais WHERE id = $material_id");
}

header("Location: listar_materiais.php");
exit();
