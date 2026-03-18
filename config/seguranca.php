<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

class Seguranca {
    private $conexao;
    
    // Construtor - conecta ao banco automaticamente
    public function __construct() {
        $this->conectarBanco();
    }
    
    // Conexão com MySQL (phpMyAdmin)
    private function conectarBanco() {
        $host = 'localhost';
        $banco = 'sistema_seguro';
        $usuario = 'root';     // Usuário padrão do XAMPP/WAMP
        $senha = '';           // Senha padrão é vazia no XAMPP
        
        try {
            $this->conexao = new PDO(
                "mysql:host=$host;dbname=$banco;charset=utf8",
                $usuario,
                $senha
            );
            
            $this->conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            die("Erro no banco de dados. Tente novamente mais tarde.");
        }
    }
    
    // ========== SEGURANÇA BÁSICA ==========
    
    // 1. Proteção contra XSS (limpa entrada do usuário)
    public function limparDado($dado) {
        $dado = trim($dado);                    // Remove espaços extras
        $dado = stripslashes($dado);             // Remove barras invertidas
        $dado = htmlspecialchars($dado);         // Converte caracteres especiais
        return $dado;
    }
    
    // 2. Token CSRF (protege contra ataques de formulário)
    public function gerarTokenCSRF() {
        if (empty($_SESSION['token'])) {
            $_SESSION['token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['token'];
    }
    
    public function verificarTokenCSRF($token) {
        return isset($_SESSION['token']) && $_SESSION['token'] === $token;
    }
    
    // 3. cria Hash de senha 
    public function criarHashSenha($senha) {
        return password_hash($senha, PASSWORD_DEFAULT);
    }
    
    public function verificarSenha($senha, $hash) {
        return password_verify($senha, $hash);
    }
    
    // ========== AUTENTICAÇÃO ==========
    
    // Faz login do usuário
    public function fazerLogin($login, $senha) {
        $sql = "SELECT * FROM usuarios WHERE login = ?";
        $comando = $this->conexao->prepare($sql);
        $comando->execute([$login]);
        $usuario = $comando->fetch();
        
        if ($usuario && $this->verificarSenha($senha, $usuario['senha'])) {
            // Login bem-sucedido
            session_regenerate_id(true);  // Previne sequestro de sessão
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_login'] = $usuario['login'];
            $_SESSION['usuario_tipo'] = $usuario['tipo'];
            $_SESSION['ultima_atividade'] = time();
            return true;
        }
        
        // Pequena pausa para evitar ataques de força bruta
        sleep(1);
        return false;
    }
    
    // Verifica se está logado
    public function estaLogado() {
        // Verifica se existe sessão
        if (empty($_SESSION['usuario_id'])) {
            return false;
        }
        
        // Verifica tempo de inatividade (30 minutos)
        $tempo_maximo = 1800; // 30 minutos em segundos
        if (time() - $_SESSION['ultima_atividade'] > $tempo_maximo) {
            $this->fazerLogout();
            return false;
        }
        
        // Atualiza tempo da última atividade
        $_SESSION['ultima_atividade'] = time();
        return true;
    }
    
    // Verifica tipo de usuário
    public function isAdmin() {
        return isset($_SESSION['usuario_tipo']) && $_SESSION['usuario_tipo'] === 'admin';
    }
    
    public function isComum() {
        return isset($_SESSION['usuario_tipo']) && $_SESSION['usuario_tipo'] === 'comum';
    }
    
    // Controle de acesso (páginas protegidas)
    public function verificarAcesso($tipo_necessario = null) {
        if (!$this->estaLogado()) {
            header('Location: index.php');
            exit;
        }
        
        if ($tipo_necessario === 'admin' && !$this->isAdmin()) {
            die("Acesso negado! Você não é administrador.");
        }
        
        if ($tipo_necessario === 'comum' && !$this->isComum()) {
            die("Acesso negado!");
        }
    }
    
    // Logout
    public function fazerLogout() {
        $_SESSION = array();
        session_destroy();
    }
    
    // ========== OPERAÇÕES COM BANCO ==========
    
    // Cadastrar novo usuário (apenas admin)
    public function cadastrarUsuario($login, $senha, $tipo) {
        try {
            $sql = "INSERT INTO usuarios (login, senha, tipo) VALUES (?, ?, ?)";
            $comando = $this->conexao->prepare($sql);
            $senha_hash = $this->criarHashSenha($senha);
            return $comando->execute([$login, $senha_hash, $tipo]);
        } catch(PDOException $e) {
            return false; // Login duplicado ou erro
        }
    }
}

// Cria uma instância global para usar em todas as páginas
$seguranca = new Seguranca();
?>