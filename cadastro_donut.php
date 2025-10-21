<?php 
// Interface cadastro das comidas (cadastro_donut.php): Gerenciamento de comidas CRUD
// Nona página que deve ser criada
session_start();
require_once 'autenticacao.php';
verifica_login(); // Garante que só usuários logados acessem
require_once 'db.php';

// Habilita a exibição de erros para depuração
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$pdo = conectar();

$msg = '';
$erro = '';
$donut_edicao = null;
$em_edicao = false;

// Processamento de exclusão
if (isset($_GET['acao'], $_GET['id']) && $_GET['acao'] === 'excluir') {
    $id = (int)$_GET['id'];
    try{
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM movimentacao WHERE id_donut = ?');
        $stmt->execute([$id]);
        $total_movimentacoes = $stmt->fetchColumn();

        if ($total_movimentacoes > 0) {
            $erro = "Não é possível excluir um donut que possui movimentações.";
        } else {
            $stmt = $pdo->prepare('DELETE FROM donut WHERE id_donut = ?');
            $stmt->execute([$id]);
            $msg = "Donut excluído com sucesso.";
        }
    } catch (PDOException $e) {
        $erro = "Erro ao excluir donut: " . $e->getMessage();
    }
}

// Carrega dados da donut para edição
if (isset($_GET['acao'], $_GET['id']) && $_GET['acao'] === 'editar') {
    $id = (int)$_GET['id'];
    $stmt = $pdo->prepare('SELECT * FROM donut WHERE id_donut = ?');
    $stmt->execute([$id]);
    $donut_edicao = $stmt->fetch();
    if ($donut_edicao) {
        $em_edicao = true;
    } else {
        $erro = "Donut não encontrado para edição.";
    }
}

// Processamento do formulário de cadastro/edição
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $nome = trim($_POST['nome'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $categoria = trim($_POST['categoria'] ?? '');
    $origem = trim($_POST['origem'] ?? '');
    $ingredientes = trim($_POST['ingredientes'] ?? '');
    $porcao = trim($_POST['porcao'] ?? '');
    $calorias = (int)($_POST['calorias'] ?? 0);
    $estoqueminimo = (int)($_POST['estoqueminimo'] ?? 0);
    $quantidadeestoque = (int)($_POST['quantidadeestoque'] ?? 0);

    if ($nome === '' || $estoqueminimo < 0) {
        $erro = 'Por favor, preencha todos os campos obrigatórios (*) corretamente.';
    } else {
        try {
            if ($id) {
                // Atualiza o donut existente
                $stmt = $pdo->prepare("
                    UPDATE donut SET 
                        nome = ?, descricao = ?, categoria = ?, origem = ?, ingredientes = ?, 
                        porcao = ?, calorias = ?, estoque_minimo = ? 
                    WHERE id_donut = ?");
                $stmt->execute([
                    $nome, $descricao, $categoria, $origem, $ingredientes, 
                    $porcao, $calorias, $estoqueminimo, $id
                ]);
                $msg = "Donut atualizado com sucesso.";
            } else {
                // Insere um novo donut
                if ($quantidadeestoque < 0) {
                    $erro = 'A quantidade em estoque inicial não pode ser negativa.';
                } else {
                    $stmt = $pdo->prepare("
                    INSERT INTO donut (nome, descricao, categoria, origem, ingredientes, porcao, calorias, estoque_minimo, quantidade_estoque) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([
                        $nome, $descricao, $categoria, $origem, $ingredientes, 
                        $porcao, $calorias, $estoqueminimo, $quantidadeestoque
                    ]);
                    $msg = "Donut cadastrado com sucesso.";
                }
            }
        } catch (PDOException $e) {
            $erro = "Erro ao salvar donut: " . $e->getMessage();
        }
    }
}

//Filtro de busca
$termo_busca = trim($_GET['busca'] ?? '');
if (isset($_GET['limpar'])) {
    header('Location: cadastro_donut.php');
    exit;
}

// BUsca a lista de donuts para exibição
$params = [];
$sql = "SELECT * FROM donut";
if ($termo_busca) {
    $sql .= " WHERE nome LIKE ? OR categoria LIKE ?";
    $params[] = "%$termo_busca%";
    $params[] = "%$termo_busca%";
}
$sql .= " ORDER BY nome";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$donuts = $stmt->fetchAll();

//Calcula o estoque ATUAL de cada donut
$estoque_atual_donut = [];
foreach ($donuts as $c) {
    $stmtEstoque = $pdo->prepare("
        SELECT quantidade_estoque + IFNULL((
            SELECT SUM(CASE WHEN tipo_movimentacao = 'entrada' THEN quantidade ELSE -quantidade END) 
            FROM movimentacao WHERE id_donut = ?
        ), 0) AS estoque_atual
        FROM donut WHERE id_donut = ?
    ");
    $stmtEstoque->execute([$c['id_donut'], $c['id_donut']]);
    $estoque_atual_donut[$c['id_donut']] = (int)$stmtEstoque->fetchColumn();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Donut</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php require_once 'header.php'; ?>

<h2>Cadastro de Donut</h2>

<?php if ($msg): ?>
    <div class="alert"><?php echo htmlspecialchars($msg); ?></div>
<?php endif; ?>
<?php if ($erro): ?>
    <div class="erro"><?php echo htmlspecialchars($erro); ?></div>
<?php endif; ?>

<form method="post" action="cadastro_donut.php<?php if ($em_edicao) echo '?acao=editar&id=' . $donut_edicao['id_donut']; ?>">
    <input type="hidden" name="id" value="<?php echo $donut_edicao['id_donut'] ?? ''; ?>" />
    
    <label for="nome">Nome*:</label>
    <input type="text" id="nome" name="nome" maxlength="100" required value="<?php echo htmlspecialchars($donut_edicao['nome'] ?? ''); ?>" />
    
    <label for="descricao">Descrição:</label>
    <textarea id="descricao" name="descricao"><?php echo htmlspecialchars($donut_edicao['descricao'] ?? ''); ?></textarea>
    
    <label for="categoria">Categoria:</label>
    <input type="text" id="categoria" name="categoria" maxlength="50" value="<?php echo htmlspecialchars($donut_edicao['categoria'] ?? ''); ?>" />
    
    <label for="origem">Origem (Região/Estado):</label>
    <input type="text" id="origem" name="origem" maxlength="50" value="<?php echo htmlspecialchars($donut_edicao['origem'] ?? ''); ?>" />
    
    <label for="ingredientes">Ingredientes Principais:</label>
    <textarea id="ingredientes" name="ingredientes"><?php echo htmlspecialchars($donut_edicao['ingredientes'] ?? ''); ?></textarea>
    
    <label for="porcao">Porção:</label>
    <input type="text" id="porcao" name="porcao" maxlength="50" value="<?php echo htmlspecialchars($donut_edicao['porcao'] ?? ''); ?>" />
    
    <label for="calorias">Calorias (kcal):</label>
    <input type="number" id="calorias" min="0" name="calorias" value="<?php echo htmlspecialchars($donut_edicao['calorias'] ?? ''); ?>" />
    
    <label for="estoqueminimo">Estoque Mínimo*:</label>
    <input type="number" id="estoqueminimo" min="0" name="estoqueminimo" required value="<?php echo htmlspecialchars($donut_edicao['estoque_minimo'] ?? ''); ?>" />
    
    <label for="quantidadeestoque">Quantidade em Estoque (Inicial)*:</label>
    <input type="number" id="quantidadeestoque" min="0" name="quantidadeestoque" required value="<?php echo htmlspecialchars($donut_edicao['quantidade_estoque'] ?? '0'); ?>"
    <?php echo ($em_edicao ? 'readonly' : ''); ?> />
    <?php if ($em_edicao): ?>
        <div class="info-msg">A quantidade só pode ser alterada via Gestão de Estoque.</div>
    <?php endif; ?>
    <br> <br> <br>
    <button type="submit"><?php echo $em_edicao ? 'Atualizar Donut' : 'Cadastrar Donut'; ?></button> 
    <?php if ($em_edicao): ?>
        <a href="cadastro_donut.php" style="margin-left: 10px;">Cancelar Edição</a>
    <?php endif; ?>
</form>
<br>
<hr/>
<form method="get" action="cadastro_donut.php">
    <label for="busca">Buscar por nome ou categoria:</label>
    <input type="text" id="busca" name="busca" value="<?php echo htmlspecialchars($termo_busca); ?>" />
    <button type="submit">Buscar</button>
    <button type="submit" name="limpar" value="1">Limpar</button>
</form>
<br> <br>

<table border="1">
    <thead>
        <tr>
            <th>Nome</th>
            <th>Categoria</th>
            <th>Estoque Mínimo</th>
            <th>Estoque Atual</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($donuts): ?>
            <?php foreach ($donuts as $c):
                $estoque_atual = $estoque_atual_donut[$c['id_donut']];
                $classe = ($estoque_atual <= $c['estoque_minimo']) ? 'estoque-baixo' : '';
            ?>
                <tr class="<?php echo $classe; ?>">
                    <td><?php echo htmlspecialchars($c['nome']); ?></td>
                    <td><?php echo htmlspecialchars($c['categoria']); ?></td>
                    <td><?php echo (int)$c['estoque_minimo']; ?></td>
                    <td><?php echo $estoque_atual; ?></td>
                    <td>
                        <a href="cadastro_donut.php?acao=editar&id=<?php echo (int)$c['id_donut']; ?>">Editar</a> |
                        <a href="cadastro_donut.php?acao=excluir&id=<?php echo (int)$c['id_donut']; ?>" onclick="return confirm('Tem certeza que deseja excluir?');">Excluir</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="5">Nenhum donut encontrado.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<?php require_once 'footer.php'; ?>
</body>
</html>