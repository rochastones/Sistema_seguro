<?php
require_once 'config/seguranca.php';

if (!$seguranca->isAdmin()) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Área do Administrador</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Acesso para Administradores</h1>
        
        <div class="menu">
            <a href="cadastro.php">Cadastrar Usuários &nbsp;&nbsp;|</a> 
            <a href="logout.php">Sair</a>
        </div>
        
        <p>Acesso permitido: <strong><?php echo $_SESSION['usuario_login']; ?></strong>!</p>
        <p>Página exclusiva para administradores.</p>
    </div>
</body>
</html>