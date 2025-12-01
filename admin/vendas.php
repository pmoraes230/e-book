<?php
require_once '../config/init.php';
if (!isLoggedIn() || !isAdmin()) redirect('../login.php');

$stmt = $pdo->query("
    SELECT p.*, u.nome as usuario_nome 
    FROM pagamentos p 
    JOIN usuarios u ON p.id_usuario = u.id_usuario 
    ORDER BY p.id_pagamento DESC
");
$vendas = $stmt->fetchAll();

$total_receita = $pdo->query("SELECT SUM(valor_pago) FROM pagamentos")->fetchColumn() ?: 0;
$total_vendas = $pdo->query("SELECT COUNT(*) FROM pagamentos")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório de Vendas - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/vendas.css">
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1>Relatório de Vendas</h1>
            <a href="index.php" class="btn-back">Voltar</a>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div style="font-size:36px;font-weight:bold;color:#4a148c;">
                    R$ <?php echo number_format($total_receita, 2, ',', '.'); ?>
                </div>
                <div style="color:#666;margin-top:5px;">Receita Total</div>
            </div>
            <div class="stat-card">
                <div style="font-size:36px;font-weight:bold;color:#10b981;"><?php echo $total_vendas; ?></div>
                <div style="color:#666;margin-top:5px;">Total Vendas</div>
            </div>
        </div>

        <div class="tabela-usuarios">
            <div class="tabela-header">
                <h3>Últimas Vendas (<?php echo count($vendas); ?>)</h3>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Usuário</th>
                        <th>Valor</th>
                        <th>Forma Pagamento</th>
                        <th>Data</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($vendas as $venda): ?>
                        <tr>
                            <td><?php echo $venda['id_pagamento']; ?></td>
                            <td><?php echo htmlspecialchars($venda['usuario_nome']); ?></td>
                            <td>R$ <?php echo number_format($venda['valor_pago'], 2, ',', '.'); ?></td>
                            <td><?php echo $venda['forma_pagamento']; ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($venda['data_pagamento'] ?? 'now')); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>