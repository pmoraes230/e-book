<?php
require_once '../config/init.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - E-books Online</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1>Painel Administrativo</h1>
            <p>Bem-vindo, <strong><?php echo htmlspecialchars($_SESSION['usuario_nome']); ?>!</strong></p>
            <a href="../logout.php" class="admin-btn" style="display: inline-block; padding: 12px 24px; background: #ef4444; margin-top: 20px;">Sair</a>
        </div>

        <div class="admin-stats">
            <?php
            $total_usuarios = $pdo->query("SELECT COUNT(*) FROM usuarios")->fetchColumn();
            $total_livros = $pdo->query("SELECT COUNT(*) FROM livros")->fetchColumn();
            $total_vendas = $pdo->query("SELECT COUNT(*) FROM pagamentos")->fetchColumn();
            $total_receita = $pdo->query("SELECT SUM(valor_pago) FROM pagamentos")->fetchColumn() ?: 0;
            ?>
            
            <div class="stat-card">
                <div class="stat-number"><?php echo $total_usuarios; ?></div>
                <div class="stat-label">Usuários</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-number"><?php echo $total_livros; ?></div>
                <div class="stat-label">Livros</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-number"><?php echo $total_vendas; ?></div>
                <div class="stat-label">Vendas</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-number">R$ <?php echo number_format($total_receita, 2, ',', '.'); ?></div>
                <div class="stat-label">Receita Total</div>
            </div>
        </div>

        <div class="admin-actions">
            <a href="livros.php" class="admin-btn">Gerenciar Livros</a>
            <a href="usuarios.php" class="admin-btn">Gerenciar Usuários</a>
            <a href="categorias.php" class="admin-btn">Gerenciar Categorias</a>
            <a href="vendas.php" class="admin-btn">Relatório de Vendas</a>
            <a href="config.php" class="admin-btn">Configurações</a>
        </div>
    </div>
</body>
</html>