<?php
include 'conexao.php';

$mensagem = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];
    $confirmar = $_POST['confirmar'];

    if ($senha !== $confirmar) {
        $mensagem = "As senhas não coincidem.";
    } else {
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

        // Verifica se o email já existe
        $sql = "SELECT id FROM usuarios WHERE email = '$email'";
        $res = $conexao->query($sql);

        if ($res->num_rows > 0) {
            $mensagem = "Este email já está cadastrado.";
        } else {
            $sql = "INSERT INTO usuarios (email, senha) VALUES ('$email', '$senhaHash')";
            if ($conexao->query($sql) === TRUE) {
                header("Location: login.php?cadastro=sucesso");
                exit();
            } else {
                $mensagem = "Erro ao cadastrar: " . $conexao->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Usuário</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/x-icon" href="favicon.ico">
</head>
<body>
    <div class="page-container" style="max-width: 400px;">
        <h2>Criar Conta</h2>

        <?php if (!empty($mensagem)) echo "<p style='color:red;'>$mensagem</p>"; ?>

        <form method="POST">
            <label>Email:</label><br>
            <input type="email" name="email" required><br><br>

            <label>Senha:</label><br>
            <input type="password" name="senha" required><br><br>

            <label>Confirmar Senha:</label><br>
            <input type="password" name="confirmar" required><br><br>

            <input type="submit" value="Cadastrar">
        </form>
        <p style="margin-top: 15px;"><a href="login.php">← Já tenho conta</a></p>
    </div>
</body>
</html>
