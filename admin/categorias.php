<?php
require_once '../config/init.php';
if (!isLoggedIn() || !isAdmin()) redirect('../login.php');

// CRIAR CATEGORIA
if ($_POST) {
    $nome = trim($_POST['nome']);
    $pdo->prepare("INSERT INTO categorias (nome) VALUES (?)")->execute([$nome]);
    redirect('categorias.php?msg=criada');
}

// DELETAR CATEGORIA
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM categorias WHERE id_categoria = ?")->execute([$id]);
    redirect('categorias.php?msg=deletada');
}

$categorias = $pdo->query("SELECT * FROM categorias ORDER BY nome")->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Categorias - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/categorias.css">
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1>Gerenciar Categorias</h1>
            <a href="index.php" class="btn-back">Voltar</a>
        </div>

        <?php if (isset($_GET['msg'])): ?>
            <div class="msg">Categoria <?php echo $_GET['msg']; ?> com sucesso!</div>
        <?php endif; ?>

        <div class="form-cadastro">
            <h2>Nova Categoria</h2>
            <form method="POST">
                <div class="form-group">
                    <label>Nome da Categoria</label>
                    <input type="text" name="nome" required placeholder="Ex: Ficção, Romance">
                </div>
                <button type="submit" class="btn-cadastrar">Criar Categoria</button>
            </form>
        </div>

        <div class="tabela-usuarios">
            <div class="tabela-header">
                <h3>Categorias (<?php echo count($categorias); ?>)</h3>
            </div>
            <table>
                <thead>
                    <tr><th>ID</th><th>Nome</th><th>Livros</th><th>Ações</th></tr>
                </thead>
                <tbody>
                    <?php foreach($categorias as $cat): 
                        $stmt = $pdo->prepare("SELECT COUNT(*) FROM livros WHERE id_categoria = ?");
                        $stmt->execute([$cat['id_categoria']]);
                        $livros = $stmt->fetchColumn();
                    ?>
                        <tr>
                            <td><?php echo $cat['id_categoria']; ?></td>
                            <td><?php echo htmlspecialchars($cat['nome']); ?></td>
                            <td><?php echo $livros; ?></td>
                            <td>
                                <button class="btn-excluir" onclick="confirmDelete(<?php echo $cat['id_categoria']; ?>)">
                                    Excluir
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function confirmDelete(id) {
            if (confirm('Excluir categoria?')) {
                window.location.href = 'categorias.php?delete=' + id;
            }
        }
    </script>
</body>
</html>