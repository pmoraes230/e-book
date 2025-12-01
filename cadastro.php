<?php
require_once 'config/database.php';

$erro = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];
    $confirmar_senha = $_POST['confirmar_senha'];
    
    // Validações
    if (empty($nome) || empty($email) || empty($senha)) {
        $erro = 'Preencha todos os campos obrigatórios!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'Email inválido!';
    } elseif ($senha !== $confirmar_senha) {
        $erro = 'As senhas não coincidem!';
    } elseif (strlen($senha) < 6) {
        $erro = 'A senha deve ter pelo menos 6 caracteres!';
    } else {
        // Verificar se email já existe
        $stmt = $pdo->prepare("SELECT id_usuario FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->rowCount() > 0) {
            $erro = 'Este email já está cadastrado!';
        } else {
            // Criptografar senha
            $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
            
            // Inserir usuário
            $stmt = $pdo->prepare("
                INSERT INTO usuarios (nome, email, senha) 
                VALUES (?, ?, ?)
            ");
            
            if ($stmt->execute([$nome, $email, $senha_hash])) {
                $sucesso = 'Conta criada com sucesso! Redirecionando para login...';
                echo "<script>
                    setTimeout(() => {
                        window.location.href = 'login.php';
                    }, 2000);
                </script>";
            } else {
                $erro = 'Erro ao criar conta. Tente novamente!';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - E-books Online</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/cadastro.css">
</head>
<body>
    <div class="container">
        <div class="cadastro-card">
            <div class="cadastro-header">
                <div class="book-icon">📚</div>
                <h1 class="titulo">Criar Conta</h1>
                <p class="subtitle">Crie sua conta e comece a comprar e-books!</p>
            </div>

            <form id="cadastroForm" class="cadastro-form" method="POST" action="cadastro.php">
                <!-- ALERTAS -->
                <?php if ($erro): ?>
                    <div class="alert alert-error" id="alertErro">
                        <span class="alert-icon">⚠️</span>
                        <?php echo htmlspecialchars($erro); ?>
                        <button type="button" class="alert-close" onclick="fecharAlerta('alertErro')">×</button>
                    </div>
                <?php endif; ?>

                <?php if ($sucesso): ?>
                    <div class="alert alert-success" id="alertSucesso">
                        <span class="alert-icon">✅</span>
                        <?php echo htmlspecialchars($sucesso); ?>
                        <button type="button" class="alert-close" onclick="fecharAlerta('alertSucesso')">×</button>
                    </div>
                <?php endif; ?>

                <!-- NOME -->
                <div class="input-container">
                    <input 
                        type="text" 
                        id="nome" 
                        name="nome" 
                        placeholder="Digite seu nome completo"
                        required
                        value="<?php echo htmlspecialchars($_POST['nome'] ?? ''); ?>"
                    >
                    <img 
                        width="20" 
                        height="20" 
                        src="https://img.icons8.com/office/40/person-male-skin-type-4.png" 
                        alt="nome"
                    >
                </div>

                <!-- EMAIL -->
                <div class="input-container">
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        placeholder="Digite seu email"
                        required
                        value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                    >
                    <img 
                        width="20" 
                        height="20" 
                        src="https://img.icons8.com/office/40/new-post.png" 
                        alt="email"
                    >
                </div>

                <!-- SENHA -->
                <div class="input-container">
                    <input 
                        type="password" 
                        id="senha" 
                        name="senha" 
                        placeholder="Crie uma senha"
                        required
                        minlength="6"
                    >
                    <img 
                        width="20" 
                        height="20" 
                        src="https://img.icons8.com/emoji/48/unlocked.png" 
                        alt="senha"
                        id="toggleSenha"
                        onclick="toggleSenha()"
                    >
                    <small class="senha-info">Mínimo 6 caracteres</small>
                </div>

                <!-- CONFIRMAR SENHA -->
                <div class="input-container">
                    <input 
                        type="password" 
                        id="confirmar_senha" 
                        name="confirmar_senha" 
                        placeholder="Confirme sua senha"
                        required
                    >
                    <img 
                        width="20" 
                        height="20" 
                        src="https://img.icons8.com/emoji/48/lock.png" 
                        alt="confirmar"
                    >
                    <span class="senha-status" id="senhaStatus"></span>
                </div>

                <!-- BOTÃO CADASTRAR -->
                <button type="submit" class="submit-button" id="btnCadastrar">
                    <span class="btn-text">Criar Conta</span>
                    <span class="btn-loading" style="display: none;">
                        <div class="spinner"></div> Criando...
                    </span>
                </button>

                <!-- LINK LOGIN -->
                <div class="login-link">
                    <p>Já tem conta? <a href="login.php">Entrar</a></p>
                </div>
            </form>
        </div>
    </div>

    <script src="assets/js/cadastro.js"></script>
</body>
</html>