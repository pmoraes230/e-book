<?php
require_once 'config/init.php';

$erro = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];

    if (empty($email) || empty($senha)) {
        $erro = 'Preencha todos os campos!';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify($senha, $usuario['senha'])) {
            $_SESSION['usuario_id'] = $usuario['id_usuario'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            $_SESSION['usuario_email'] = $usuario['email'];
            $_SESSION['usuario_tipo'] = $usuario['tipo']; // TIPO

            // REDIRECIONAMENTO INTELIGENTE
            if ($usuario['tipo'] === 'admin') {
                echo "<script>
                    setTimeout(() => {
                    window.location.href = 'admin/index.php';
                }, 1500);
                </script>";
                $sucesso = 'Login Admin realizado! Redirecionando para painel...';
            } else {
                echo "<script>
                setTimeout(() => {
                    window.location.href = 'index.php';
                }, 1500);
                </script>";
                $sucesso = 'Login realizado com sucesso! Redirecionando...';
            }
        } else {
            $erro = 'Email ou senha inválidos!';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - E-books Online</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/login.css">
</head>

<body>
    <div class="container">
        <div class="login-card">
            <div class="login-header">
                <h1 class="titulo">E-books Online</h1>
                <div class="imagem">
                    <div class="book-icon">📚</div>
                </div>
            </div>

            <form id="loginForm" class="login-form" method="POST" action="login.php">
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

                <!-- EMAIL -->
                <div class="input-container">
                    <input type="email" id="email" name="email" required placeholder="Insira seu email"
                        value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                    <img width="20" height="20" src="https://img.icons8.com/office/40/person-male-skin-type-4.png"
                        alt="usuário">
                </div>

                <!-- SENHA -->
                <div class="input-container">
                    <input type="password" id="senha" name="senha" placeholder="Insira sua senha" required>
                    <img width="20" height="20" src="https://img.icons8.com/emoji/48/unlocked.png" alt="senha"
                        id="toggleSenha" onclick="toggleSenha()">
                    <a href="#" class="forgot-password" onclick="mostrarEsqueciSenha()">Esqueci minha senha</a>
                </div>

                <!-- BOTÃO ENTRAR -->
                <button type="submit" class="submit-button" id="btnEntrar">
                    <span class="btn-text">Entrar</span>
                    <span class="btn-loading" style="display: none;">
                        <div class="spinner"></div> Carregando...
                    </span>
                </button>

                <!-- LINK CADASTRO -->
                <div class="register-link">
                    <p>Não tem conta? <a href="cadastro.php">Criar conta</a></p>
                </div>
            </form>
        </div>

        <!-- MODAL ESQUECI SENHA -->
        <div class="modal" id="modalEsqueci">
            <div class="modal-content">
                <span class="modal-close" onclick="fecharModal()">&times;</span>
                <h2>Recuperar Senha</h2>
                <p>Digite seu email para receber instruções:</p>
                <form id="formEsqueci">
                    <input type="email" placeholder="Seu email" required>
                    <button type="submit">Enviar</button>
                </form>
            </div>
        </div>
    </div>

    <script src="assets/js/login.js"></script>
</body>

</html>