<?php
require_once 'config/seguranca.php';

if ($seguranca->estaLogado()) {
    if ($seguranca->isAdmin()) {
        header('Location: admin.php');
    } else {
        header('Location: usuario.php');
    }
    exit;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
   
    if (!$seguranca->verificarTokenCSRF($_POST['token'] ?? '')) {
        die("Erro de segurança. Tente novamente.");
    }
    
    $login = $seguranca->limparDado($_POST['login'] ?? '');
    $senha = $_POST['senha'] ?? '';
    
    if ($seguranca->fazerLogin($login, $senha)) {
        if ($seguranca->isAdmin()) {
            header('Location: admin.php');
        } else {
            header('Location: usuario.php');
        }
        exit;
    } else {
        $erro = "Login ou senha inválidos!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login - Sistema Seguro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Faça seu Login</h1>
        
        <?php if ($erro): ?>
            <div class="erro"><?php echo $erro; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <input type="hidden" name="token" value="<?php echo $seguranca->gerarTokenCSRF(); ?>">
            
            <div class="campo">
                <label>Login:</label>
                <input type="text" name="login" required>
            </div>
            
            <div class="campo">
                <label>Senha:</label>
                <input type="password" name="senha" required>
            </div>
            
            <button type="submit">Entrar</button>
        </form>   
       
    </div>
</body>
</html>