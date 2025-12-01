<?php
require_once '../config/init.php';
if (!isLoggedIn() || !isAdmin()) redirect('../login.php');

// PROMOVER/REBAIXAR USUÁRIO
if (isset($_GET['promover'])) {
    $id = (int)$_GET['promover'];
    $pdo->prepare("UPDATE usuarios SET tipo = 'admin' WHERE id_usuario = ?")->execute([$id]);
    redirect('usuarios.php?msg=promovido');
}

if (isset($_GET['rebaixar'])) {
    $id = (int)$_GET['rebaixar'];
    $pdo->prepare("UPDATE usuarios SET tipo = 'cliente' WHERE id_usuario = ?")->execute([$id]);
    redirect('usuarios.php?msg=rebaixado');
}

// LISTAR USUÁRIOS
$usuarios = $pdo->query("SELECT * FROM usuarios ORDER BY data_cadastro DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Usuários - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/usuarios.css">
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1>Gerenciar Usuários (<?php echo count($usuarios); ?>)</h1>
            <a href="index.php" class="btn-back">← Voltar</a>
        </div>

        <?php if (isset($_GET['msg'])): ?>
            <div class="msg success">
                Usuário <?php echo $_GET['msg'] === 'promovido' ? 'promovido' : 'rebaixado'; ?> com sucesso!
            </div>
        <?php endif; ?>

        <div class="tabela-usuarios">
            <div class="tabela-header">
                <h3>Lista de Usuários</h3>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Email</th>
                        <th>Tipo</th>
                        <th>Data Cadastro</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($usuarios as $user): ?>
                        <tr>
                            <td><?php echo $user['id_usuario']; ?></td>
                            <td><?php echo htmlspecialchars($user['nome']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td>
                                <span class="badge <?php echo $user['tipo']; ?>">
                                    <?php echo $user['tipo'] === 'admin' ? 'Admin' : 'Cliente'; ?>
                                </span>
                            </td>
                            <td><?php echo date('d/m/Y H:i', strtotime($user['data_cadastro'])); ?></td>
                            <td>
                                <?php if ($user['tipo'] === 'cliente'): ?>
                                    <a href="?promover=<?php echo $user['id_usuario']; ?>" 
                                       class="btn-admin" 
                                       onclick="return confirm('Promover para Admin?')">
                                        Promover
                                    </a>
                                <?php else: ?>
                                    <a href="?rebaixar=<?php echo $user['id_usuario']; ?>" 
                                       class="btn-cliente" 
                                       onclick="return confirm('Rebaixar para Cliente?')">
                                        Rebaixar
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>