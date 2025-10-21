<!-- Sétima página a ser feita -->
<!-- Interface principal do sistema (principal.php): Cabeçalho comum das páginas -->
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Redondelly - Controle de Estoque</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Controle de Estoque - Redondelly</h1>
        <nav>
            <a href="principal.php">Página Principal</a>
            <a href="cadastro_donut.php">Cadastro de Donut</a>
            <a href="gestao_estoque.php">Gestão de Estoque</a>
            <a href="logout.php">Sair</a>
        </nav>
        <p style="padding: 5px;">Bem-vindo(a), <strong><?= htmlspecialchars($_SESSION['usuario_nome']) ?></strong></p>
    </header>

    <hr>