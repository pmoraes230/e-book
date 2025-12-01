<?php
require_once 'config/init.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$id_livro = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("
    SELECT l.*, c.nome as categoria 
    FROM livros l 
    JOIN categorias c ON l.id_categoria = c.id_categoria 
    WHERE l.id_livro = ?
");
$stmt->execute([$id_livro]);
$livro = $stmt->fetch();

if (!$livro) {
    redirect('index.php');
}

// Livros relacionados (mesma categoria)
$stmt = $pdo->prepare("
    SELECT * FROM livros 
    WHERE id_categoria = ? AND id_livro != ? 
    ORDER BY RAND() LIMIT 4
");
$stmt->execute([$livro['id_categoria'], $id_livro]);
$relacionados = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($livro['titulo']); ?> - E-books Online</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="assets/css/livro.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="livro-container">
        <div class="livro-detalhes">
            <!-- CAPA -->
            <div style="display: flex; justify-content: center; flex-direction: column; align-items: center;">
                <img src="<?php echo $livro['imagem'] ?: 'https://via.placeholder.com/300x400/4a148c/ffffff?text=' . urlencode($livro['titulo']); ?>" 
                     alt="<?php echo htmlspecialchars($livro['titulo']); ?>" class="capa-grande">
            </div>

            <!-- INFO -->
            <div class="info-livro">
                <span class="categoria-tag"><?php echo htmlspecialchars($livro['categoria']); ?></span>
                
                <h1><?php echo htmlspecialchars($livro['titulo']); ?></h1>
                <p class="autor">por <?php echo htmlspecialchars($livro['autor']); ?></p>
                
                <div class="preco-detalhe">
                    R$ <?php echo number_format($livro['preco'], 2, ',', '.'); ?>
                </div>

                <div style="display: flex; gap: 15px; align-items: center; margin: 25px 0;">
                    <a href="#" class="btn-comprar-agora" onclick="adicionarCarrinho(<?php echo $livro['id_livro']; ?>); return false;">
                        🛒 Adicionar ao Carrinho
                    </a>
                    <button class="btn-adicionar-detalhe" onclick="adicionarCarrinho(<?php echo $livro['id_livro']; ?>);">
                        ➕ Adicionar
                    </button>
                </div>

                <?php if ($livro['descricao']): ?>
                    <div class="descricao">
                        <strong>📖 Sobre este livro:</strong>
                        <p style="margin-top: 15px; color: #333;"><?php echo nl2br(htmlspecialchars($livro['descricao'])); ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- LIVROS RELACIONADOS -->
        <?php if ($relacionados): ?>
            <div class="relacionados">
                <h2>📚 Livros Relacionados</h2>
                <div class="book-list-rel">
                    <?php foreach($relacionados as $rel): ?>
                        <div class="book" style="height: 100%;">
                            <a href="livro.php?id=<?php echo $rel['id_livro']; ?>">
                                <img src="<?php echo $rel['imagem'] ?: 'https://via.placeholder.com/180x240/4a148c/ffffff?text=' . urlencode($rel['titulo']); ?>" 
                                     alt="<?php echo htmlspecialchars($rel['titulo']); ?>">
                                <h3><?php echo htmlspecialchars($rel['titulo']); ?></h3>
                                <p class="autor"><?php echo htmlspecialchars($rel['autor']); ?></p>
                                <p class="preco">R$ <?php echo number_format($rel['preco'], 2, ',', '.'); ?></p>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <?php include 'includes/footer.php'; ?>
    
    <script src="assets/js/script.js"></script>
    <script src="assets/js/carrinho.js"></script>
</body>
</html>