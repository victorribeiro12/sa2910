<?php
require_once 'db.php';

// Se o usuário já estiver logado, redireciona para as tarefas
if (isset($_SESSION['user_id'])) {
    redirect('tarefas.php');
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bem-vindo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="cadastro-container"> <!-- Reutilizando o estilo do container de cadastro/login -->
            <h2>Bem-vindo à Gestão de Tarefas</h2>
            <div class="form-group btn-group">
                <a href="registrar.php" class="btn">Cadastre-se</a>
                <a href="login.php" class="btn">Fazer Login</a>
            </div>
        </div>
    </div>
</body>
</html>