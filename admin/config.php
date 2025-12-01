<?php
require_once '../config/init.php';
if (!isLoggedIn() || !isAdmin()) redirect('../login.php');
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configurações - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/config.css">
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1>Configurações do Sistema</h1>
            <a href="index.php" class="btn-back">Voltar</a>
        </div>

        <div class="config-grid">
            <div class="form-cadastro">
                <h2>Informações do Sistema</h2>
                <div class="info-box">
                    <p><strong>Versão:</strong> 2.0</p>
                    <p><strong>PHP:</strong> <?php echo phpversion(); ?></p>
                    <p><strong>Banco de Dados:</strong> MySQL</p>
                    <p><strong>Admins Ativos:</strong> 
                        <?php 
                        $stmt = $pdo->query("SELECT COUNT(*) FROM usuarios WHERE tipo='admin'");
                        echo $stmt->fetchColumn(); 
                        ?>
                    </p>
                </div>
            </div>

            <div class="form-cadastro">
                <h2>Configurações de Frete</h2>
                <form method="POST" action="salvar_config.php">
                    <div class="form-group">
                        <label>Frete Grátis acima de R$</label>
                        <input type="number" step="0.01" name="frete_gratis" value="99.90" required>
                    </div>
                    <div class="form-group">
                        <label>Valor do Frete Fixo</label>
                        <input type="number" step="0.01" name="frete_fixo" value="9.90" required>
                    </div>
                    <button type="submit" class="btn-cadastrar">Salvar Configurações</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>