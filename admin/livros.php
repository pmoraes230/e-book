<?php
require_once '../config/init.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

$mensagem = '';
if ($_POST) {
    $titulo = trim($_POST['titulo']);
    $autor = trim($_POST['autor']);
    $preco = (float) $_POST['preco'];
    $descricao = trim($_POST['descricao']);
    $id_categoria = (int) $_POST['id_categoria'];

    // Upload imagem
    $imagem = null;
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
        $extensao = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
        $imagem = 'livro_' . time() . '.' . $extensao;
        move_uploaded_file($_FILES['imagem']['tmp_name'], "../assets/uploads/$imagem");
    }

    $stmt = $pdo->prepare("INSERT INTO livros (titulo, autor, preco, descricao, imagem, id_categoria) VALUES (?, ?, ?, ?, ?, ?)");
    if ($stmt->execute([$titulo, $autor, $preco, $descricao, $imagem, $id_categoria])) {
        $mensagem = '<div style="background:#10b981;color:white;padding:15px;border-radius:10px;margin:20px 0;">✅ Livro cadastrado com sucesso!</div>';
    }
}

$stmt = $pdo->query("SELECT l.*, c.nome as categoria FROM livros l JOIN categorias c ON l.id_categoria = c.id_categoria ORDER BY l.id_livro DESC");
$livros = $stmt->fetchAll();

$categorias = $pdo->query("SELECT * FROM categorias")->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Livros - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/livro.css">
</head>

<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1>Gerenciar Livros</h1>
            <a href="index.php" class="btn-back">← Voltar ao Dashboard</a>
        </div>

        <?php if (isset($_GET['msg'])): ?>
            <div style="background:#10b981;color:white;padding:15px;border-radius:10px;margin:20px 0;">
                <?php
                if ($_GET['msg'] === 'excluido')
                    echo 'Livro excluído com sucesso!';
                elseif ($_GET['msg'] === 'erro')
                    echo 'Erro ao excluir livro!';
                elseif ($_GET['msg'] === 'nao_encontrado')
                    echo 'Livro não encontrado!';
                ?>
            </div>
        <?php endif; ?>

        <?php echo $mensagem ?? ''; ?>

        <div class="form-cadastro">
            <h2>Cadastrar Novo Livro</h2>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-row">
                    <div class="form-group">
                        <label>Título *</label>
                        <input type="text" name="titulo" required>
                    </div>
                    <div class="form-group">
                        <label>Autor *</label>
                        <input type="text" name="autor" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Preço (R$) *</label>
                        <input type="number" name="preco" step="0.01" min="0.01" required>
                    </div>
                    <div class="form-group">
                        <label>Categoria *</label>
                        <select name="id_categoria" required>
                            <option value="">Selecione...</option>
                            <?php foreach ($categorias as $cat): ?>
                                <option value="<?php echo $cat['id_categoria']; ?>">
                                    <?php echo htmlspecialchars($cat['nome']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Imagem (opcional)</label>
                        <input type="file" name="imagem" accept="image/*">
                    </div>
                </div>
                <div class="form-group">
                    <label>Descrição</label>
                    <textarea name="descricao" rows="4" placeholder="Descrição do livro..."></textarea>
                </div>
                <button type="submit" class="btn-cadastrar">Cadastrar Livro</button>
            </form>
        </div>

        <div class="tabela-livros">
            <div class="tabela-header">
                <h3>Livros Cadastrados (<?php echo count($livros); ?>)</h3>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Capa</th>
                        <th>Título</th>
                        <th>Autor</th>
                        <th>Preço</th>
                        <th>Categoria</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($livros as $livro): ?>
                        <tr>
                            <td><img src="../assets/uploads/<?php echo $livro['imagem'] ?: 'https://via.placeholder.com/60x80/4a148c/fff?text=Livro'; ?>"
                                    class="capa-mini" alt=""></td>
                            <td><?php echo htmlspecialchars($livro['titulo']); ?></td>
                            <td><?php echo htmlspecialchars($livro['autor']); ?></td>
                            <td>R$ <?php echo number_format($livro['preco'], 2, ',', '.'); ?></td>
                            <td><?php echo htmlspecialchars($livro['categoria']); ?></td>
                            <td>
                                <a href="editar_livro.php?id=<?php echo $livro['id_livro']; ?>"
                                    style="background:#3b82f6;color:white;padding:6px 12px;border-radius:6px;text-decoration:none;margin-right:10px;">✏️
                                    Editar</a>
                                <button class="btn-excluir"
                                    onclick="confirmarExclusao(<?php echo $livro['id_livro']; ?>)">🗑️ Excluir</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function confirmarExclusao(id) {
            if (confirm('Tem certeza que deseja excluir este livro?')) {
                window.location.href = `excluir_livro.php?id=${id}`;
            }
        }
    </script>
</body>

</html>