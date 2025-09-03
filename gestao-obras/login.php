<?php
session_start();
include 'conexao.php';

$erro = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    // Busca o usuário pelo email
    $sql = "SELECT * FROM usuarios WHERE email = '$email'";
    $res = $conexao->query($sql);

    if ($res->num_rows == 1) {
        $usuario = $res->fetch_assoc();

        // Verifica a senha criptografada
        if (password_verify($senha, $usuario['senha'])) {
            $_SESSION['usuario'] = $usuario['email'];
            header("Location: dashboard.php");
            exit();
        } else {
            $erro = "Senha incorreta.";
        }
    } else {
        $erro = "Usuário não encontrado.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/x-icon" href="favicon.ico">
</head>
<body>
    <div class="page-container" style="max-width: 400px;">
        <h2>Login</h2>

        <?php if (!empty($erro)) echo "<p style='color:red;'>$erro</p>"; ?>
        <?php if (isset($_GET['cadastro']) && $_GET['cadastro'] == "sucesso") echo "<p style='color:green;'>Cadastro realizado com sucesso! Faça login.</p>"; ?>

        <form method="POST">
            <label>Email:</label><br>
            <input type="email" name="email" required><br><br>

            <label>Senha:</label><br>
            <input type="password" name="senha" required><br><br>

            <input type="submit" value="Entrar">
        </form>

        <p style="margin-top: 10px;"><a href="cadastro.php">Criar conta</a></p>
    </div>
</body>
</html>
