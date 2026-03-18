<?php
require_once 'config/seguranca.php';

// LINHA TEMPORÁRIA - Permite primeiro cadastro
$primeiro_usuario = false; 

// Só admin pode acessar (exceto para primeiro cadastro)
if (!$seguranca->isAdmin() && !$primeiro_usuario) {
    header('Location: index.php');
    exit;
}

/* Só admin pode acessar
if (!$seguranca->isAdmin()) {
    header('Location: index.php');
    exit;
}*/

$mensagem = '';
$erro = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if (!$seguranca->verificarTokenCSRF($_POST['token'] ?? '')) {
        die("Erro de segurança. Tente novamente.");
    }
    
    $login = $seguranca->limparDado($_POST['login'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $tipo = $seguranca->limparDado($_POST['tipo'] ?? '');
      
    if (strlen($login) < 3) {
        $erro = "Login deve ter pelo menos 3 caracteres";
    } elseif (strlen($senha) < 4) {
        $erro = "Senha deve ter pelo menos 4 caracteres";
    } elseif (!in_array($tipo, ['admin', 'comum'])) {
        $erro = "Tipo de usuário inválido";
    } else {
        if ($seguranca->cadastrarUsuario($login, $senha, $tipo)) {
            $mensagem = "Usuário cadastrado com sucesso!";
        } else {
            $erro = "Erro ao cadastrar. Login pode já existir.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Usuários</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Entre com o novo usuário</h1>
        
        
        
        <?php if ($mensagem): ?>
            <div class="sucesso"><?php echo $mensagem; ?></div>
        <?php endif; ?>
        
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
                                   
            <div class="campo">
                <label>Tipo:</label>
                <select name="tipo" required>
                    <option value="admin">Administrador</option>
                    <option value="comum">Usuário Comum</option>
                </select>
            </div>          
            
            <button type="submit">Confirmar Cadastramento</button><br><br><br>

            <div class="menu">
            <a href="admin.php">Retornar a página Inicial&nbsp;&nbsp;&nbsp;&nbsp;|</a> 
            <a href="logout.php">Sair</a>
            </div>
            
        </form>
    </div>
</body>
</html>