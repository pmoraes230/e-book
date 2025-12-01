<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-books Online</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="assets/css/carrinho.css"> <!-- ✅ CSS CARRINHO -->
</head>
<body>
    <header>
        <div class="header-container">
            <h1><a href="index.php">📚 E-books Online</a></h1>
            <nav>
                <a href="index.php">Início</a>
                <a href="#categorias">Categorias</a>
                <?php if (isset($_SESSION['usuario_id'])): ?>
                    <span>Olá, <?php echo htmlspecialchars($_SESSION['usuario_nome'] ?? ''); ?>!</span>
                    <a href="logout.php">Sair</a>
                <?php else: ?>
                    <a href="login.php">Login</a>
                    <a href="cadastro.php">Cadastro</a>
                <?php endif; ?>
                <button id="btnAbrirCarrinho" onclick="abrirCarrinho()">
                    🛒 Carrinho <span id="carrinhoBadge"></span>
                </button>
            </nav>
        </div>
    </header>

    <!-- ✅ MODAL CARRINHO (HTML PURO) -->
    <div id="carrinhoModal">
        <div class="cabecalho">
            <h3>🛒 Carrinho de Compras</h3>
            <button class="fechar-carrinho" onclick="fecharCarrinho()">×</button>
        </div>
        
        <div id="carrinhoLista"></div>
        
        <div id="carrinhoVazio">
            <img src="https://img.icons8.com/emoji/96/shopping-cart.png" alt="Carrinho vazio">
            <h4>Seu carrinho está vazio</h4>
            <p>Adicione livros para começar sua compra!</p>
            <a href="index.php" class="btn-continuar">🔍 Continuar Comprando</a>
        </div>
        
        <div id="carrinhoTotal"></div>
    </div>

    <div id="carrinhoOverlay" onclick="fecharCarrinho()"></div>

    <!-- ✅ TOAST CONTAINER -->
    <div id="toastContainer"></div>
</body>
</html>