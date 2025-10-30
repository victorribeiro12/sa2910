<?php
require_once 'db.php';

$email = '';
$error = '';

// Se o usuário já estiver logado, redireciona para as tarefas
if (isset($_SESSION['user_id'])) {
    redirect('tarefas.php');
}

// Verifica se o formulário foi submetido
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];

    if (empty($email) || empty($senha)) {
        $error = "Por favor, preencha e-mail e senha.";
    } else {
        $sql = "SELECT id, nome, senha_hash FROM usuarios WHERE email = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        if ($user = mysqli_fetch_assoc($result)) {
            // Usuário encontrado, verifica a senha
            if (password_verify($senha, $user['senha_hash'])) {
                // Senha correta, inicia a sessão
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['nome'];
                redirect('tarefas.php');
            } else {
                $error = "E-mail ou senha inválidos.";
            }
        } else {
            $error = "E-mail ou senha inválidos.";
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="cadastro-container">
            <h2>Login</h2>
            
            <?php if (!empty($error)): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>

            <?php if (isset($_SESSION['flash_message'])): ?>
                <div class="success"><?php echo $_SESSION['flash_message']; ?></div>
                <?php unset($_SESSION['flash_message']); ?>
            <?php endif; ?>

            <form action="login.php" method="post">
                <div class="form-group">
                    <label for="email">E-mail</label>
                    <input type="email" name="email" id="email" placeholder="Digite seu e-mail" value="<?php echo htmlspecialchars($email); ?>" required>
                </div>
                <div class="form-group">
                    <label for="senha">Senha</label>
                    <input type="password" name="senha" id="senha" placeholder="Digite sua senha" required>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn">Entrar</button>
                </div>
            </form>
            <div class="link-container">
                <a href="registrar.php">Não tem uma conta? Registre-se</a>
            </div>
        </div>
    </div>
</body>
</html>