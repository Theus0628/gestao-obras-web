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
$sql = "SELECT id, nome FROM obras WHERE usuario_id = $usuario_id";
$obras = $conexao->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Relatório Financeiro</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/x-icon" href="favicon.ico">
</head>
<body>
    <div class="page-container">
    <h2>Relatório Financeiro por Obra</h2>
    <a href="dashboard.php">← Voltar</a><br><br>

    <?php if ($obras->num_rows > 0): ?>
        <table border="1" cellpadding="8" cellspacing="0">
            <tr>
                <th>Obra</th>
                <th>Total com Materiais (R$)</th>
                <th>Total Entradas (R$)</th>
                <th>Saldo (R$)</th>
            </tr>
            <?php while ($obra = $obras->fetch_assoc()): ?>
                <?php
                $obra_id = $obra['id'];

                // Total com materiais
                $sqlMateriais = "SELECT SUM(custo * quantidade) AS total_materiais
                                 FROM materiais
                                 JOIN etapas ON materiais.etapa_id = etapas.id
                                 WHERE etapas.obra_id = $obra_id";
                $resMat = $conexao->query($sqlMateriais)->fetch_assoc();
                $totalMateriais = $resMat['total_materiais'] ?? 0;

                // Total de entradas (se tiver a tabela `financeiro`)
                $sqlEntradas = "SELECT SUM(valor) AS total_entradas
                                FROM financeiro
                                WHERE obra_id = $obra_id AND tipo = 'entrada'";
                $resEnt = $conexao->query($sqlEntradas)->fetch_assoc();
                $totalEntradas = $resEnt['total_entradas'] ?? 0;

                $saldo = $totalEntradas - $totalMateriais;
                ?>
                <tr>
                    <td><?= $obra['nome'] ?></td>
                    <td><?= number_format($totalMateriais, 2, ',', '.') ?></td>
                    <td><?= number_format($totalEntradas, 2, ',', '.') ?></td>
                    <td><strong><?= number_format($saldo, 2, ',', '.') ?></strong></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>Você ainda não cadastrou nenhuma obra.</p>
    <?php endif; ?>
    </div>
</body>
</html>
