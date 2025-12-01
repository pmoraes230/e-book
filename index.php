<?php
require_once 'config/init.php';

$livros = listarLivros($pdo);
$categorias = listarCategorias($pdo);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-books Online</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>

<body>
    <?php include 'includes/header.php'; ?>

    <!-- BANNER -->
    <div class="banner">
        Encontre seu próximo livro favorito 📚
    </div>

    <!-- BARRA DE BUSCA -->
    <div class="search-box">
        <form method="GET" action="index.php">
            <input type="text" name="busca" placeholder="Buscar livros, autores ou gêneros..."
                value="<?php echo htmlspecialchars($_GET['busca'] ?? ''); ?>">
            <button type="submit">Buscar</button>
        </form>
    </div>

    <!-- CATEGORIAS -->
    <section class="categories">
        <h2>Categorias</h2>
        <div class="category-list">
            <?php foreach ($categorias as $cat): ?>
                <a href="?categoria=<?php echo $cat['id_categoria']; ?>" class="category">
                    <?php echo htmlspecialchars($cat['nome']); ?>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- LIVROS -->
    <section class="books-section">
        <h2><?php echo htmlspecialchars($_GET['categoria'] ?? ''); ?>Mais Vendidos</h2>
        <div class="book-list">
            <?php
            $categoria_id = $_GET['categoria'] ?? null;
            $livros_filtrados = listarLivros($pdo, $categoria_id);
            foreach ($livros_filtrados as $livro):
                ?>
                <div class="book">
                    <!-- LINK APENAS NA IMAGEM/TÍTULO -->
                    <a href="livro.php?id=<?php echo $livro['id_livro']; ?>" class="book-link">
                        <img src="./assets/uploads/<?php echo $livro['imagem'] ?: 'https://via.placeholder.com/180x240/4a148c/ffffff?text=' . urlencode($livro['titulo']); ?>"
                            alt="<?php echo htmlspecialchars($livro['titulo']); ?>">
                        <h3><?php echo htmlspecialchars($livro['titulo']); ?></h3>
                        <p class="autor"><?php echo htmlspecialchars($livro['autor']); ?></p>
                        <p class="preco">R$ <?php echo number_format($livro['preco'], 2, ',', '.'); ?></p>
                    </a>

                    <button class="btn-adicionar" onclick="adicionarCarrinho(<?php echo $livro['id_livro']; ?>, this)">
                        ➕ Adicionar
                    </button>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script src="assets/js/script.js"></script>
    <script src="assets/js/carrinho.js"></script>
</body>

</html>