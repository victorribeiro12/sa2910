<?php
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    // Se não houver sessão de usuário, redireciona para o login.
    redirect('login.php');
}

// Pega o nome do arquivo atual para destacar o link no menu
$pagina_atual = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minhas Tarefas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Sidebar Lateral -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h3>Olá, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h3>
        </div>
        <nav class="sidebar-nav">
            <a href="tarefas.php" class="<?php echo ($pagina_atual == 'tarefas.php') ? 'active' : ''; ?>">
                Minhas Tarefas
            </a>
            <a href="tarefa_nova.php" class="<?php echo ($pagina_atual == 'tarefa_nova.php' || $pagina_atual == 'tarefa_editar.php') ? 'active' : ''; ?>">
                Nova Tarefa
            </a>
        </nav>
        <div class="sidebar-footer">
            <a href="logout.php" class="logout-btn">Sair</a>
        </div>
    </div>

    <!-- Conteúdo Principal -->
    <div class="main-content">
        <div class="container-with-sidebar">