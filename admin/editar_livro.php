<?php
require_once '../config/init.php';
if (!isLoggedIn() || !isAdmin()) redirect('../login.php');

$id_livro = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// BUSCAR LIVRO
$stmt = $pdo->prepare("SELECT * FROM livros WHERE id_livro = ?");
$stmt->execute([$id_livro]);
$livro = $stmt->fetch();

if (!$livro) {
    redirect('livros.php?msg=nao_encontrado');
}

// CATEGORIAS
$categorias = $pdo->query("SELECT * FROM categorias ORDER BY nome")->fetchAll();

// ATUALIZAR LIVRO
$mensagem = '';
if ($_POST) {
    $titulo = trim($_POST['titulo']);
    $autor = trim($_POST['autor']);
    $preco = (float)$_POST['preco'];
    $descricao = trim($_POST['descricao']);
    $id_categoria = (int)$_POST['id_categoria'];
    
    // UPLOAD NOVA IMAGEM
    $imagem = $livro['imagem'];
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
        // DELETAR ANTIGA
        if ($livro['imagem'] && file_exists("../assets/uploads/" . $livro['imagem'])) {
            unlink("../assets/uploads/" . $livro['imagem']);
        }
        
        // SALVAR NOVA
        $extensao = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
        $imagem = 'livro_' . time() . '_' . $id_livro . '.' . $extensao;
        move_uploaded_file($_FILES['imagem']['tmp_name'], "../assets/uploads/$imagem");
    }
    
    // ATUALIZAR BANCO
    $stmt = $pdo->prepare("
        UPDATE livros 
        SET titulo = ?, autor = ?, preco = ?, descricao = ?, imagem = ?, id_categoria = ? 
        WHERE id_livro = ?
    ");
    
    if ($stmt->execute([$titulo, $autor, $preco, $descricao, $imagem, $id_categoria, $id_livro])) {
        $mensagem = '<div style="background:#10b981;color:white;padding:15px;border-radius:10px;margin:20px 0;">Livro atualizado com sucesso!</div>';
        // ATUALIZAR DADOS NA PÁGINA
        $livro['titulo'] = $titulo;
        $livro['autor'] = $autor;
        $livro['preco'] = $preco;
        $livro['descricao'] = $descricao;
        $livro['imagem'] = $imagem;
        $livro['id_categoria'] = $id_categoria;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Livro - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/editar_livros.css">
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1>Editar Livro</h1>
            <a href="livros.php" class="btn-back">← Voltar</a>
        </div>

        <?php echo $mensagem ?? ''; ?>

        <!-- PRÉ-VISUALIZAÇÃO ATUAL -->
        <div class="livro-atual">
            <div>
                <h3 style="margin-bottom:10px;color:#333;"><?php echo htmlspecialchars($livro['titulo']); ?></h3>
                <p style="color:#666;margin:5px 0;"><strong>Autor:</strong> <?php echo htmlspecialchars($livro['autor']); ?></p>
                <p style="color:#4a148c;font-size:18px;font-weight:bold;margin:5px 0;">
                    R$ <?php echo number_format($livro['preco'], 2, ',', '.'); ?>
                </p>
                <?php if ($livro['descricao']): ?>
                    <p style="color:#666;margin-top:10px;line-height:1.5;"><?php echo htmlspecialchars($livro['descricao']); ?></p>
                <?php endif; ?>
            </div>
            <img src="../assets/uploads/<?php echo $livro['imagem'] ?: 'https://via.placeholder.com/200x280/4a148c/fff?text=Livro'; ?>" 
                 alt="<?php echo htmlspecialchars($livro['titulo']); ?>" class="capa-atual">
        </div>

        <!-- FORMULÁRIO EDIÇÃO -->
        <div class="form-cadastro">
            <h2>Atualizar Informações</h2>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-row">
                    <div class="form-group">
                        <label>Título *</label>
                        <input type="text" name="titulo" value="<?php echo htmlspecialchars($livro['titulo']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Autor *</label>
                        <input type="text" name="autor" value="<?php echo htmlspecialchars($livro['autor']); ?>" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Preço (R$) *</label>
                        <input type="number" name="preco" step="0.01" min="0.01" 
                               value="<?php echo number_format($livro['preco'], 2, ',', '.'); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Categoria *</label>
                        <select name="id_categoria" required>
                            <option value="">Selecione...</option>
                            <?php foreach($categorias as $cat): ?>
                                <option value="<?php echo $cat['id_categoria']; ?>" 
                                    <?php echo $livro['id_categoria'] == $cat['id_categoria'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['nome']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Nova Imagem (deixe vazio para manter atual)</label>
                        <input type="file" name="imagem" accept="image/*">
                        <small style="color:#666;">Formato: JPG, PNG | Máx: 5MB</small>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Descrição</label>
                    <textarea name="descricao" rows="4" placeholder="Descrição do livro..."><?php echo htmlspecialchars($livro['descricao']); ?></textarea>
                </div>
                
                <button type="submit" class="btn-salvar">Salvar Alterações</button>
            </form>
        </div>
    </div>
</body>
</html> 