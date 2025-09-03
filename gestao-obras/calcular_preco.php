<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['usuario'];
$sqlUsuario = "SELECT id FROM usuarios WHERE email = '$email'";
$resUsuario = $conexao->query($sqlUsuario);
$usuario_id = $resUsuario->fetch_assoc()['id'];

// Soma total de custo dos materiais
$sql = "
SELECT SUM(m.custo * m.quantidade) AS total
FROM materiais m
JOIN etapas e ON m.etapa_id = e.id
JOIN obras o ON e.obra_id = o.id
WHERE o.usuario_id = $usuario_id
";
$res = $conexao->query($sql);
$totalBruto = $res->fetch_assoc()['total'] ?? 0;

// Calcula valor com lucro
$lucro = $_POST['lucro'] ?? '';
$valorFinal = '';
if ($_SERVER["REQUEST_METHOD"] == "POST" && is_numeric($lucro)) {
    $valorFinal = $totalBruto + ($totalBruto * ($lucro / 100));
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Calcular Preço para o Cliente</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="page-container" style="max-width: 600px;">
        <h2>Calcular Preço Final</h2>
        <a href="dashboard.php">← Voltar</a><br><br>

        <p><strong>Total em materiais:</strong> R$ <?= number_format($totalBruto, 2, ',', '.') ?></p>

        <form method="POST">
            <label>Porcentagem de lucro desejada (%):</label><br>
            <input type="number" name="lucro" value="<?= htmlspecialchars($lucro) ?>" step="0.01" required><br><br>

            <input type="submit" value="Calcular Valor Final">
        </form>

        <?php if ($valorFinal !== ''): ?>
            <p><strong>Preço sugerido para o cliente:</strong> R$ <?= number_format($valorFinal, 2, ',', '.') ?></p>
        <?php endif; ?>
    </div>
</body>
</html>
