<?php
session_start();
require_once __DIR__ . '/database.php';

// ✅ FUNÇÕES COMPATÍVEIS COM SUAS TABELAS
function isLoggedIn() {
    return isset($_SESSION['usuario_id']);
}

function getUsuarioNome() {
    return $_SESSION['usuario_nome'] ?? '';
}

function redirect($url) {
    header("Location: $url");
    exit;
}   

function listarLivros($pdo, $categoria_id = null) {
    $sql = "SELECT * FROM livros";
    $params = [];
    
    if ($categoria_id) {
        $sql .= " WHERE id_categoria = ?";
        $params[] = $categoria_id;
    }
    
    $sql .= " ORDER BY id_livro DESC LIMIT 12";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function listarCategorias($pdo) {
    $stmt = $pdo->prepare("SELECT * FROM categorias ORDER BY nome");
    $stmt->execute();
    return $stmt->fetchAll();
}

function isAdmin() {
    return isset($_SESSION['usuario_tipo']) && $_SESSION['usuario_tipo'] === 'admin';
}

function login($email, $senha) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch();
    
    if ($usuario && password_verify($senha, $usuario['senha'])) {
        $_SESSION['usuario_id'] = $usuario['id_usuario'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        $_SESSION['usuario_tipo'] = $usuario['tipo'];
        return true;
    }
    return false;
}
?>