<?php
// FUNÇÕES PARA LIVROS E CATEGORIAS
function listarLivros($pdo, $categoria_id = null) {
    $sql = "SELECT * FROM livros";
    $params = [];
    
    if ($categoria_id) {
        $sql .= " WHERE id_categoria = ?";
        $params[] = $categoria_id;
    }
    
    $sql .= " ORDER BY id_livro DESC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function listarCategorias($pdo) {
    $stmt = $pdo->prepare("SELECT * FROM categorias ORDER BY nome");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// FUNÇÃO PARA CARRINHO
function obterTotalItensCarrinho($pdo, $usuario_id) {
    $stmt = $pdo->prepare("SELECT SUM(quantidade) as total FROM carrinho WHERE id_usuario = ?");
    $stmt->execute([$usuario_id]);
    return (int)($stmt->fetch()['total'] ?? 0);
}
?>