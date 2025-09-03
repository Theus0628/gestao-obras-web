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
SELECT m.*, e.nome AS etapa_nome
FROM materiais m
JOIN etapas e ON m.etapa_id = e.id
JOIN obras o ON e.obra_id = o.id
JOIN usuarios u ON o.usuario_id = u.id
WHERE m.id = $material_id AND u.email = '$email'
";
$res = $conexao->query($sql);

if ($res->num_rows == 0) {
    header("Location: listar_materiais.php");
    exit();
}

$material = $res->fetch_assoc();

// Se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $quantidade = $_POST['quantidade'];
    $custo = $_POST['custo'];
    $fornecedor = $_POST['fornecedor'];

    $sqlUpdate = "
        UPDATE materiais
        SET nome = '$nome',
            quantidade = $quantidade,
            custo = $custo,
            fornecedor = '$fornecedor'
        WHERE id = $material_id
    ";

    if ($conexao->query($sqlUpdate) === TRUE) {
        header("Location: listar_materiais.php");
        exit();
    } else {
        $erro = "Erro ao atualizar: " . $conexao->error;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Material</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="page-container">
        <h2>Editar Material</h2>
        <a href="listar_materiais.php">← Voltar</a><br><br>

        <?php if (isset($erro)) echo "<p style='color:red;'>$erro</p>"; ?>

        <form method="POST">
            <label>Material:</label><br>
            <input type="text" name="nome" value="<?= $material['nome'] ?>" required><br><br>

            <label>Quantidade:</label><br>
            <input type="number" name="quantidade" value="<?= $material['quantidade'] ?>" required><br><br>

            <label>Custo (R$):</label><br>
            <input type="number" step="0.01" name="custo" value="<?= $material['custo'] ?>" required><br><br>

            <label>Fornecedor:</label><br>
            <input type="text" name="fornecedor" value="<?= $material['fornecedor'] ?>"><br><br>

            <input type="submit" value="Atualizar">
        </form>
    </div>
</body>
</html>
