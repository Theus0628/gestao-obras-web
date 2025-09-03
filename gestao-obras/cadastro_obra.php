
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'conexao.php';

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

// Consulta o ID do usuário logado
$emailUsuario = $_SESSION['usuario'];
$sqlUsuario = "SELECT id FROM usuarios WHERE email = '$emailUsuario'";
$resultado = $conexao->query($sqlUsuario);
$usuario = $resultado->fetch_assoc();
$usuario_id = $usuario['id'];

// Cadastro da obra
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $endereco = $_POST['endereco'];
    $cliente = $_POST['cliente'];
    $data_inicio = $_POST['data_inicio'];
    $data_fim = $_POST['data_fim'];

    $sql = "INSERT INTO obras (nome, endereco, cliente, data_inicio, data_fim, usuario_id)
            VALUES ('$nome', '$endereco', '$cliente', '$data_inicio', '$data_fim', $usuario_id)";

    if ($conexao->query($sql) === TRUE) {
        $mensagem = "Obra cadastrada com sucesso!";
    } else {
        $mensagem = "Erro ao cadastrar obra: " . $conexao->error;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Obra</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/x-icon" href="favicon.ico">
</head>
<body>
    <div class="page-container">
    <h2>Cadastrar Nova Obra</h2>

    <?php if (isset($mensagem)) echo "<p style='color:green;'>$mensagem</p>"; ?>

    <form method="POST">
        <label>Nome da Obra:</label>
        <input type="text" name="nome" required><br><br>

        <label>Endereço:</label><br>
        <textarea name="endereco" required></textarea><br><br>

        <label>Cliente:</label><br>
        <input type="text" name="cliente" required><br><br>

        <label>Data de Início:</label><br>
        <input type="date" name="data_inicio" required><br><br>

        <label>Data de Término:</label><br>
        <input type="date" name="data_fim"><br><br>

        <input type="submit" value="Cadastrar">
    </form>

    <p><a href="dashboard.php">← Voltar para o Painel</a></p>
    <br>
</body>
</html>

