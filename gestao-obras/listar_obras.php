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

// Busca as obras do usuário
$sql = "SELECT * FROM obras WHERE usuario_id = $usuario_id";
$resultado = $conexao->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Minhas Obras</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/x-icon" href="favicon.ico">
</head>
<body>
    <h2>Lista de Obras Cadastradas</h2>
    <a href="dashboard.php">← Voltar para o Painel</a>
    <br><br>

    <?php if ($resultado->num_rows > 0): ?>
        <table border="1" cellpadding="8" cellspacing="0">
            <tr>
                <th>Nome</th>
                <th>Endereço</th>
                <th>Cliente</th>
                <th>Início</th>
                <th>Término</th>
            </tr>
            <?php while ($obra = $resultado->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $obra['nome']; ?></td>
                    <td><?php echo $obra['endereco']; ?></td>
                    <td><?php echo $obra['cliente']; ?></td>
                    <td><?php echo $obra['data_inicio']; ?></td>
                    <td><?php echo $obra['data_fim']; ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>Você ainda não cadastrou nenhuma obra.</p>
    <?php endif; ?>
</body>
</html>
