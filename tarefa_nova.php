<?php
require_once 'db.php';


if (!isset($_SESSION['user_id'])) {
    redirect('login.php');
}

$titulo = $descricao = $prazo = '';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = trim($_POST['titulo']);
    $descricao = trim($_POST['descricao']);
    $prazo = $_POST['prazo'];
    $user_id = $_SESSION['user_id'];

    if (empty($titulo)) {
        $error = "O título da tarefa é obrigatório.";
    } else {
        $sql = "INSERT INTO tarefas (user_id, titulo, descricao, prazo) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        $prazo_final = empty($prazo) ? null : $prazo;
        mysqli_stmt_bind_param($stmt, "isss", $user_id, $titulo, $descricao, $prazo_final);

        if (mysqli_stmt_execute($stmt)) {
            redirect('tarefas.php');
        } else {
            $error = "Erro ao criar a tarefa. Tente novamente.";
        }
        mysqli_stmt_close($stmt);
    }
}

// Só inclui o header.php depois do processamento do POST
require_once 'header.php';
?>

<h2>Criar Nova Tarefa</h2>

<?php if ($error): ?>
    <div class="error"><?php echo $error; ?></div>
<?php endif; ?>

<form action="tarefa_nova.php" method="post" class="form-tarefa">
    <div class="form-group">
        <label for="titulo">Título</label>
        <input type="text" name="titulo" id="titulo" placeholder="Digite o título da tarefa" value="<?php echo htmlspecialchars($titulo); ?>" required>
    </div>
    <div class="form-group">
        <label for="descricao">Descrição</label>
        <textarea name="descricao" id="descricao" placeholder="Descreva os detalhes da tarefa"><?php echo htmlspecialchars($descricao); ?></textarea>
    </div>
    <div class="form-group">
        <label for="prazo">Prazo</label>
        <input type="date" name="prazo" id="prazo" value="<?php echo htmlspecialchars($prazo); ?>">
    </div>
    <div class="form-group">
        <button type="submit" class="btn">Salvar Tarefa</button>
    </div>
</form>

<?php require_once 'footer.php'; ?>