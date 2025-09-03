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

$sql = "
SELECT 
    m.id,
    m.nome AS material_nome,
    m.quantidade,
    m.custo,
    m.fornecedor,
    e.nome AS etapa_nome,
    o.nome AS obra_nome
FROM materiais m
JOIN etapas e ON m.etapa_id = e.id
JOIN obras o ON e.obra_id = o.id
WHERE o.usuario_id = $usuario_id
ORDER BY o.nome, e.nome
";
$res = $conexao->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Materiais por Etapa</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/x-icon" href="favicon.ico">
</head>
<body>
    <div class="page-container">
        <h2>Materiais Cadastrados por Etapa</h2>
        <a href="dashboard.php">← Voltar</a><br><br>

        <?php if ($res->num_rows > 0): ?>
            <table border="1" cellpadding="8" cellspacing="0">
                <tr>
                    <th>Obra</th>
                    <th>Etapa</th>
                    <th>Material</th>
                    <th>Quantidade</th>
                    <th>Custo unitário (R$)</th>
                    <th>Total (R$)</th>
                    <th>Fornecedor</th>
                    <th>Ações</th>
                </tr>
                <?php
                $totalGeral = 0;
                while ($row = $res->fetch_assoc()):
                    $totalMaterial = $row['custo'] * $row['quantidade'];
                    $totalGeral += $totalMaterial;
                ?>
                    <tr>
                        <td><?= $row['obra_nome'] ?></td>
                        <td><?= $row['etapa_nome'] ?></td>
                        <td><?= $row['material_nome'] ?></td>
                        <td><?= $row['quantidade'] ?></td>
                        <td><?= number_format($row['custo'], 2, ',', '.') ?></td>
                        <td><?= number_format($totalMaterial, 2, ',', '.') ?></td>
                        <td><?= $row['fornecedor'] ?></td>
                        <td>
                            <a href="editar_material.php?id=<?= $row['id'] ?>">Editar</a> |
                            <a href="excluir_material.php?id=<?= $row['id'] ?>" onclick="return confirm('Tem certeza que deseja excluir este material?')">Excluir</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                <tr>
                    <td colspan="5" style="text-align: right;"><strong>Total geral:</strong></td>
                    <td colspan="3"><strong>R$ <?= number_format($totalGeral, 2, ',', '.') ?></strong></td>
                </tr>
            </table>
        <?php else: ?>
            <p>Nenhum material cadastrado ainda.</p>
        <?php endif; ?>
    </div>
</body>
</html>



