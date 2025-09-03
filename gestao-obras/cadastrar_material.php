<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

// Pega o ID do usuário logado
$email = $_SESSION['usuario'];
$sqlUsuario = "SELECT id FROM usuarios WHERE email = '$email'";
$resUsuario = $conexao->query($sqlUsuario);
$usuario = $resUsuario->fetch_assoc();
$usuario_id = $usuario['id'];

// Busca etapas das obras desse usuário
$sqlEtapas = "
    SELECT e.id, e.nome AS etapa_nome, o.nome AS obra_nome
    FROM etapas e
    JOIN obras o ON e.obra_id = o.id
    WHERE o.usuario_id = $usuario_id
";
$resEtapas = $conexao->query($sqlEtapas);

// Cadastro do material
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $quantidade = $_POST['quantidade'];
    $custo = $_POST['custo'];
    $fornecedor = $_POST['fornecedor'];
    $etapa_id = $_POST['etapa_id'];

    $sql = "INSERT INTO materiais (nome, quantidade, custo, fornecedor, etapa_id)
            VALUES ('$nome', $quantidade, $custo, '$fornecedor', $etapa_id)";

    if ($conexao->query($sql) === TRUE) {
        $mensagem = "Material cadastrado com sucesso!";
    } else {
        $mensagem = "Erro ao cadastrar material: " . $conexao->error;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Material</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/x-icon" href="favicon.ico">
</head>
<body>
    <div class="page-container">
    <h2>Cadastrar Material para Etapa</h2>
    <a href="dashboard.php">← Voltar</a><br><br>

    <?php if (isset($mensagem)) echo "<p style='color:green;'>$mensagem</p>"; ?>

    <?php if ($resEtapas->num_rows > 0): ?>
        <form method="POST">
            <label>Etapa:</label><br>
            <select name="etapa_id" required>
                <?php while ($etapa = $resEtapas->fetch_assoc()): ?>
                    <option value="<?= $etapa['id'] ?>">
                        <?= $etapa['obra_nome'] ?> - <?= $etapa['etapa_nome'] ?>
                    </option>
                <?php endwhile; ?>
            </select><br><br>

            <label>Nome do Material:</label><br>
            <input type="text" name="nome" required><br><br>

            <label>Quantidade:</label><br>
            <input type="number" name="quantidade" required><br><br>

            <label>Custo (R$):</label><br>
            <input type="number" step="0.01" name="custo"><br><br>

            <label>Fornecedor:</label><br>
            <input type="text" name="fornecedor"><br><br>

            <input type="submit" value="Cadastrar">
        </form>
    <?php else: ?>
        <p>Você precisa cadastrar uma etapa primeiro!</p>
    <?php endif; ?>
    </div>
</body>
</html>
