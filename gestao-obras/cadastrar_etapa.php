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

// Buscar obras do usuário
$sqlObras = "SELECT id, nome FROM obras WHERE usuario_id = $usuario_id";
$resObras = $conexao->query($sqlObras);

// Cadastro da etapa
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $obra_id = $_POST['obra_id'];

    $sql = "INSERT INTO etapas (nome, descricao, obra_id)
            VALUES ('$nome', '$descricao', $obra_id)";

    if ($conexao->query($sql) === TRUE) {
        $mensagem = "Etapa cadastrada com sucesso!";
    } else {
        $mensagem = "Erro ao cadastrar etapa: " . $conexao->error;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Etapa</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/x-icon" href="favicon.ico">

</head>
<body>
    <div class="page-container">
    <h2>Cadastrar Etapa da Obra</h2>
    <a href="dashboard.php">← Voltar</a><br><br>

    <?php if (isset($mensagem)) echo "<p style='color:green;'>$mensagem</p>"; ?>

    <?php if ($resObras->num_rows > 0): ?>
        <form method="POST">
            <label>Obra:</label><br>
            <select name="obra_id" required>
                <?php while ($obra = $resObras->fetch_assoc()): ?>
                    <option value="<?= $obra['id'] ?>"><?= $obra['nome'] ?></option>
                <?php endwhile; ?>
            </select><br><br>

            <label>Nome da Etapa:</label><br>
            <input type="text" name="nome" required><br><br>

            <label>Descrição:</label><br>
            <textarea name="descricao"></textarea><br><br>

            <input type="submit" value="Cadastrar">
        </form>
    <?php else: ?>
        <p>Você precisa cadastrar uma obra primeiro!</p>
    <?php endif; ?>
    </div>
</body>
</html>
