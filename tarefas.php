<?php
require_once 'header.php'; // Inclui o cabeçalho com CSS interno

$user_id = $_SESSION['user_id'];

// Buscar todas as tarefas do usuário logado
$sql = "SELECT id, titulo, descricao, status, prazo FROM tarefas WHERE user_id = ? ORDER BY created_at DESC";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$tarefas = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_stmt_close($stmt);

// Dicionário para traduzir o status
$status_map = [
    'pendente' => 'Pendente',
    'em_andamento' => 'Em Andamento',
    'concluida' => 'Concluída'
];
?>

<h2>Minhas Tarefas</h2>

<?php if (empty($tarefas)): ?>
    <div class="empty-state">
        <p>Você ainda não tem tarefas.</p>
        <a href="tarefa_nova.php" class="btn">Criar Nova Tarefa</a>
    </div>
<?php else: ?>
    <ul class="task-list">
        <?php foreach ($tarefas as $tarefa): ?>
            <li class="task-item">
                <h4><?php echo htmlspecialchars($tarefa['titulo']); ?></h4>
                <p><?php echo nl2br(htmlspecialchars($tarefa['descricao'])); ?></p>
                <p class="status">Status: <span class="status-badge status-<?php echo $tarefa['status']; ?>"><?php echo $status_map[$tarefa['status']]; ?></span></p>
                <?php if ($tarefa['prazo']): ?>
                    <p class="prazo">📅 Prazo: <?php echo date('d/m/Y', strtotime($tarefa['prazo'])); ?></p>
                <?php endif; ?>

                <div class="task-actions">
                    <form action="tarefa_acao.php" method="post" class="status-form">
                        <input type="hidden" name="id_tarefa" value="<?php echo $tarefa['id']; ?>">
                        <select name="novo_status" class="status-select">
                            <option value="pendente" <?php echo ($tarefa['status'] == 'pendente') ? 'selected' : ''; ?>>Pendente</option>
                            <option value="em_andamento" <?php echo ($tarefa['status'] == 'em_andamento') ? 'selected' : ''; ?>>Em Andamento</option>
                            <option value="concluida" <?php echo ($tarefa['status'] == 'concluida') ? 'selected' : ''; ?>>Concluída</option>
                        </select>
                        <button type="submit" name="acao" value="mudar_status">Alterar</button>
                    </form>
                    
                    <a href="tarefa_editar.php?id=<?php echo $tarefa['id']; ?>" class="btn-edit">Editar</a>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<?php require_once 'footer.php'; ?>