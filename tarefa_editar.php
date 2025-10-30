<?php

require_once 'db.php';

$user_id = $_SESSION['user_id'];
$tarefa_id = null;
$tarefa = null;
$error = '';

// PROCESSAMENTO DO POST E REDIRECT ANTES DE QUALQUER HTML
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tarefa_id = $_POST['id_tarefa'];
    $titulo = trim($_POST['titulo']);
    $descricao = trim($_POST['descricao']);
    $prazo = $_POST['prazo'];

    if (empty($titulo)) {
        $error = "O título da tarefa é obrigatório.";
        $tarefa = [
            'titulo' => $titulo,
            'descricao' => $descricao,
            'prazo' => $prazo
        ];
    } else {
        $sql = "UPDATE tarefas SET titulo = ?, descricao = ?, prazo = ? WHERE id = ? AND user_id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        $prazo_final = empty($prazo) ? null : $prazo;
        mysqli_stmt_bind_param($stmt, "sssii", $titulo, $descricao, $prazo_final, $tarefa_id, $user_id);

        if (mysqli_stmt_execute($stmt)) {
            redirect('tarefas.php'); // Redireciona antes de qualquer HTML
        } else {
            $error = "Erro ao atualizar a tarefa. Tente novamente.";
            $tarefa = [
                'titulo' => $titulo,
                'descricao' => $descricao,
                'prazo' => $prazo
            ];
        }
        mysqli_stmt_close($stmt);
    }
}

// BUSCA OS DADOS DA TAREFA PARA PREENCHER O FORMULÁRIO (CASO GET)
if (!$tarefa && isset($_GET['id'])) {
    $tarefa_id = $_GET['id'];

    $sql = "SELECT titulo, descricao, prazo FROM tarefas WHERE id = ? AND user_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $tarefa_id, $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $tarefa = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if (!$tarefa) {
        require_once 'header.php';
        echo "<div class='error'>Tarefa não encontrada ou não pertence a você.</div>";
        require_once 'footer.php';
        exit();
    }
} else if (!$tarefa && $_SERVER["REQUEST_METHOD"] != "POST") {
    require_once 'header.php';
    echo "<div class='error'>ID da tarefa não especificado.</div>";
    require_once 'footer.php';
    exit();
}

// SÓ AGORA INCLUA O HEADER.PHP E O HTML
require_once 'header.php';
?>

<h2>Editar Tarefa</h2>

<?php if ($error): ?>
    <div class="error"><?php echo $error; ?></div>
<?php endif; ?>

<form action="tarefa_editar.php" method="post" class="form-tarefa">
    <input type="hidden" name="id_tarefa" value="<?php echo $tarefa_id; ?>">

    <div class="form-group">
        <label for="titulo">Título</label>
        <input type="text" name="titulo" id="titulo" placeholder="Digite o título da tarefa" value="<?php echo htmlspecialchars($tarefa['titulo']); ?>" required>
    </div>
    <div class="form-group">
        <label for="descricao">Descrição</label>
        <textarea name="descricao" id="descricao" placeholder="Descreva os detalhes da tarefa"><?php echo htmlspecialchars($tarefa['descricao']); ?></textarea>
    </div>
    <div class="form-group">
        <label for="prazo">Prazo</label>
        <input type="date" name="prazo" id="prazo" value="<?php echo htmlspecialchars($tarefa['prazo']); ?>">
    </div>
    <div class="form-group">
        <button type="submit" class="btn">Salvar Alterações</button>
    </div>
</form>

<?php require_once 'footer.php'; ?>