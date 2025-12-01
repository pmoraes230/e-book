<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

require_once 'config/init.php';

if (!isLoggedIn()) {
    echo json_encode([
        'success' => false, 
        'message' => '⚠️ Faça login para usar o carrinho'
    ]);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$acao = $input['acao'] ?? '';

try {
    switch ($acao) {
        case 'adicionar':
            $id_livro = (int)($input['id_livro'] ?? 0);
            $quantidade = (int)($input['quantidade'] ?? 1);
            
            // ✅ VERIFICA SE LIVRO EXISTE
            $stmt = $pdo->prepare("SELECT id_livro FROM livros WHERE id_livro = ?");
            $stmt->execute([$id_livro]);
            if (!$stmt->fetch()) {
                throw new Exception('Livro não encontrado');
            }
            
            // ✅ SALVA/ATUALIZA NA TABELA CARRINHO
            $stmt = $pdo->prepare("
                INSERT INTO carrinho (id_usuario, id_livro, quantidade) 
                VALUES (?, ?, ?) 
                ON DUPLICATE KEY UPDATE quantidade = quantidade + ?
            ");
            $stmt->execute([$_SESSION['usuario_id'], $id_livro, $quantidade, $quantidade]);
            
            echo json_encode([
                'success' => true,
                'message' => '✅ Livro adicionado ao carrinho!',
                'total_itens' => obterTotalItens()
            ]);
            break;
            
        case 'remover':
            $id_item = (int)($input['id_item'] ?? 0);
            $stmt = $pdo->prepare("DELETE FROM carrinho WHERE id_item = ? AND id_usuario = ?");
            $stmt->execute([$id_item, $_SESSION['usuario_id']]);
            
            echo json_encode([
                'success' => true,
                'total_itens' => obterTotalItens()
            ]);
            break;
            
        case 'listar':
            // ✅ BUSCA DA TABELA CARRINHO + LIVROS
            $stmt = $pdo->prepare("
                SELECT c.id_item, c.id_livro, c.quantidade, l.titulo, l.autor, l.preco, l.imagem 
                FROM carrinho c 
                JOIN livros l ON c.id_livro = l.id_livro 
                WHERE c.id_usuario = ? 
                ORDER BY c.id_item DESC
            ");
            $stmt->execute([$_SESSION['usuario_id']]);
            $itens = $stmt->fetchAll();
            
            $total = array_reduce($itens, function($sum, $item) {
                return $sum + ((float)$item['preco'] * (int)$item['quantidade']);
            }, 0);
            
            $total_itens = array_reduce($itens, function($sum, $item) {
                return $sum + (int)$item['quantidade'];
            }, 0);
            
            echo json_encode([
                'success' => true, 
                'itens' => $itens, 
                'total' => $total,
                'total_itens' => $total_itens
            ]);
            break;
            
        case 'alterar':
            $id_item = (int)($input['id_item'] ?? 0);
            $operacao = $input['operacao'] ?? '';
            
            if ($operacao === '+') {
                $stmt = $pdo->prepare("UPDATE carrinho SET quantidade = quantidade + 1 WHERE id_item = ? AND id_usuario = ?");
            } else {
                $stmt = $pdo->prepare("UPDATE carrinho SET quantidade = quantidade - 1 WHERE id_item = ? AND id_usuario = ?");
            }
            $stmt->execute([$id_item, $_SESSION['usuario_id']]);
            
            // ✅ REMOVE SE QUANTIDADE = 0
            $stmt = $pdo->prepare("DELETE FROM carrinho WHERE id_item = ? AND quantidade <= 0");
            $stmt->execute([$id_item]);
            
            echo json_encode([
                'success' => true, 
                'total_itens' => obterTotalItens()
            ]);
            break;
            
        case 'limpar':
            $stmt = $pdo->prepare("DELETE FROM carrinho WHERE id_usuario = ?");
            $stmt->execute([$_SESSION['usuario_id']]);
            
            echo json_encode([
                'success' => true, 
                'total_itens' => 0
            ]);
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => '❌ Ação inválida']);
    }
} catch (Exception $e) {
    echo json_encode([
        'success' => false, 
        'message' => '❌ Erro: ' . $e->getMessage()
    ]);
}

function obterTotalItens() {
    global $pdo;
    $stmt = $pdo->prepare("SELECT SUM(quantidade) as total FROM carrinho WHERE id_usuario = ?");
    $stmt->execute([$_SESSION['usuario_id']]);
    $result = $stmt->fetch();
    return (int)($result['total'] ?? 0);
}
?>