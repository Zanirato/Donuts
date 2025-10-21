<?php
// Interface de autenticação de usuários (Login): Tela de login - ponto de entrada
// Segunda página que deve ser criada

// Inicia sessão e importa lógica de autenticação
session_start();
require_once 'autenticacao.php';

// Verifica se o usuário já está logado e redireciona para a página principal
if (isset($_SESSION['usuario_id'])) {
    header('Location: principal.php');
    exit;
}

$erro = '';

// Processamento do formulário de login
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = $_POST['login'] ?? '';
    $senha = $_POST['senha'] ?? '';
    if ($login && $senha) {
        if (autenticar($login, $senha)) {
            // Se autenticado, redireciona para a página principal
            header('Location: principal.php');
            exit;
        } else {
            // Informa ao usuário sobre a falha 
            $erro = 'Login ou senha inválidos.';
        }
    } else {
        $erro = 'Preencha todos os campos.';
    }
}

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title> Redondelly - Login </title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Controle de Estoque - Redondelly</h2>
    <p>Acesse sua conta para gerenciar o estoque:</p>

    <?php if ($erro) echo "<div class='erro'>".htmlspecialchars($erro)."</div>"; ?>

    <!-- Formulário de Login -->
    <form method="post">
        <label for="login">Usuário:</label>
        <input type="text" id="login" name="login" required>
        <label for="senha">Senha:</label>
        <input type="password" id="senha" name="senha" required>
        <br>
        <button type="submit">Entrar</button>
    </form>
</body>
</html>