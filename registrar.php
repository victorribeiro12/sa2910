<?php
require_once 'db.php';

$nome = $email = '';
$errors = [];

// Verifica se o formulário foi submetido
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Pega e limpa os dados do formulário
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];

    // 2. Validações
    if (empty($nome)) {
        $errors[] = "O campo nome é obrigatório.";
    }
    if (empty($email)) {
        $errors[] = "O campo e-mail é obrigatório.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Formato de e-mail inválido.";
    }
    if (empty($senha)) {
        $errors[] = "O campo senha é obrigatório.";
    }

    // 3. Se não houver erros de validação, verifica o e-mail no banco
    if (empty($errors)) {
        $sql = "SELECT id FROM usuarios WHERE email = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $errors[] = "Este e-mail já está cadastrado.";
        } else {
            // 4. Se o e-mail não existe, cria o hash da senha e insere o usuário
            $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
            
            $sql_insert = "INSERT INTO usuarios (nome, email, senha_hash) VALUES (?, ?, ?)";
            $stmt_insert = mysqli_prepare($conn, $sql_insert);
            mysqli_stmt_bind_param($stmt_insert, "sss", $nome, $email, $senha_hash);

            if (mysqli_stmt_execute($stmt_insert)) {
                // Cadastro bem-sucedido, redireciona para o login com mensagem
                $_SESSION['flash_message'] = "Cadastro realizado com sucesso! Faça o login.";
                redirect('login.php');
            } else {
                $errors[] = "Erro ao cadastrar. Tente novamente.";
            }
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="cadastro-container">
            <h2>Registrar Nova Conta</h2>
            
            <?php if (!empty($errors)): ?>
                <div class="error">
                    <?php foreach ($errors as $error): ?>
                        <p><?php echo $error; ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form action="registrar.php" method="post">
                <div class="form-group">
                    <label for="nome">Nome</label>
                    <input type="text" name="nome" placeholder="Digite seu Nome" id="nome" value="<?php echo htmlspecialchars($nome); ?>" required>
                </div>
                <div class="form-group">
                    <label for="email">E-mail</label>
                    <input type="email" name="email" placeholder="Digite seu E-mail" id="email" value="<?php echo htmlspecialchars($email); ?>" required>
                </div>
                <div class="form-group">
                    <label for="senha">Senha</label>
                    <input type="password" name="senha" placeholder="Insira sua senha" id="senha" required>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn">Cadastrar</button>
                </div>
            </form>
            <div class="link-container">
                <a href="login.php">Já tem uma conta? Faça Login</a>
            </div>
        </div>
    </div>

</body>
</html>