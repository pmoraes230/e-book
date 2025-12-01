<?php
require_once '../config/init.php';
if (!isLoggedIn() || !isAdmin()) redirect('../login.php');

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    // DELETAR LIVRO
    $stmt = $pdo->prepare("DELETE FROM livros WHERE id_livro = ?");
    $sucesso = $stmt->execute([$id]);
    
    if ($sucesso) {
        // DELETAR IMAGEM
        $stmt = $pdo->prepare("SELECT imagem FROM livros WHERE id_livro = ?");
        $stmt->execute([$id]);
        $livro = $stmt->fetch();
        
        if ($livro['imagem'] && file_exists("../assets/uploads/" . $livro['imagem'])) {
            unlink("../assets/uploads/" . $livro['imagem']);
        }
    }
    
    // REDIRECIONAR COM MENSAGEM
    $msg = $sucesso ? 'excluido' : 'erro';
    redirect('livros.php?msg=' . $msg);
}

redirect('livros.php');
?>