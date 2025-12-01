<?php
require_once 'config/init.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$erro = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $forma_pagamento = $_POST['forma_pagamento'] ?? '';

    // CALCULA TOTAL DO CARRINHO
    $stmt = $pdo->prepare("
        SELECT SUM(c.quantidade * l.preco) as total
        FROM carrinho c 
        JOIN livros l ON c.id_livro = l.id_livro 
        WHERE c.id_usuario = ?
    ");
    $stmt->execute([$_SESSION['usuario_id']]);
    $total = $stmt->fetch()['total'] ?? 0;

    if ($total > 0 && in_array($forma_pagamento, ['PIX', 'CARTAO', 'BOLETO'])) {
        // ✅ SALVA PAGAMENTO
        $stmt = $pdo->prepare("
            INSERT INTO pagamentos (id_usuario, valor_pago, forma_pagamento) 
            VALUES (?, ?, ?)
        ");
        $pagamento_ok = $stmt->execute([$_SESSION['usuario_id'], $total, $forma_pagamento]);

        if ($pagamento_ok) {
            // ✅ LIMPA CARRINHO APÓS PAGAMENTO
            $stmt = $pdo->prepare("DELETE FROM carrinho WHERE id_usuario = ?");
            $stmt->execute([$_SESSION['usuario_id']]);

            $sucesso = "✅ Pagamento realizado! R$ " . number_format($total, 2, ',', '.') . " via $forma_pagamento";
        } else {
            $erro = '❌ Erro ao processar pagamento!';
        }
    } else {
        $erro = '❌ Carrinho vazio ou forma de pagamento inválida!';
    }
}

//   CARREGA ITENS DO CARRINHO
$stmt = $pdo->prepare("
    SELECT c.*, l.titulo, l.preco 
    FROM carrinho c 
    JOIN livros l ON c.id_livro = l.id_livro 
    WHERE c.id_usuario = ?
");
$stmt->execute([$_SESSION['usuario_id']]);
$itens = $stmt->fetchAll();

$total_carrinho = array_reduce($itens, function ($sum, $item) {
    return $sum + ($item['preco'] * $item['quantidade']);
}, 0);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagamento - E-books Online</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="assets/css/pagamento.css">
</head>

<body>
    <?php include 'includes/header.php'; ?>

    <div class="container-pagamento">
        <div class="form-pagamento">
            <h2>Finalizar Compra</h2>

            <?php if ($sucesso): ?>
                <div class="alert-success"><?php echo $sucesso; ?></div>
                <a href="index.php" class="btn-pagar"
                    style="display: block; text-align: center; text-decoration: none;">Continuar Comprando</a>
            <?php else: ?>
                <?php if ($erro): ?>
                    <div
                        style="background: #fee2e2; color: #dc2626; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #fecaca;">
                        <?php echo $erro; ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="input-group">
                        <label>Forma de Pagamento *</label>
                        <select name="forma_pagamento" required>
                            <option value="PIX">PIX (Instantâneo)</option>
                            <option value="CARTAO">Cartão de Crédito</option>
                            <option value="BOLETO">Boleto (3 dias)</option>
                        </select>
                    </div>

                    <div class="botoes">
                        <button type="button" class="btn-voltar" onclick="history.back()">← Voltar ao Carrinho</button>
                        <button type="submit" class="btn-pagar">Pagar R$
                            <?php echo number_format($total_carrinho, 2, ',', '.'); ?></button>
                    </div>
                </form>
            <?php endif; ?>
        </div>

        <div class="resumo-pagamento">
            <h2>Resumo da Compra</h2>
            <?php foreach ($itens as $item): ?>
                <div class="item-resumo">
                    <span><?php echo htmlspecialchars($item['titulo']); ?> (x<?php echo $item['quantidade']; ?>)</span>
                    <span>R$ <?php echo number_format($item['preco'] * $item['quantidade'], 2, ',', '.'); ?></span>
                </div>
            <?php endforeach; ?>
            <div class="total-final">
                <span>Total</span>
                <strong>R$ <?php echo number_format($total_carrinho, 2, ',', '.'); ?></strong>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
    <script src="assets/js/carrinho.js"></script>
</body>

</html>