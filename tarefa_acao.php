<?php
require_once 'db.php';

// Protege a página: o usuário precisa estar logado
if (!isset($_SESSION['user_id'])) {
    redirect('login.php');
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['acao'])) {
    
    $user_id = $_SESSION['user_id'];
    $id_tarefa = $_POST['id_tarefa'];

    if ($_POST['acao'] == 'mudar_status') {
        $novo_status = $_POST['novo_status'];
        $status_permitidos = ['pendente', 'em_andamento', 'concluida'];
        
        // Verifica se o status enviado é válido
        if (in_array($novo_status, $status_permitidos)) {
            // ATENÇÃO: A query verifica também o user_id para garantir
            // que um usuário não possa alterar a tarefa de outro.
            $sql = "UPDATE tarefas SET status = ? WHERE id = ? AND user_id = ?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "sii", $novo_status, $id_tarefa, $user_id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }
    }
    
    // Futuras ações como 'excluir' podem ser adicionadas aqui com um else if
    
}

// Ao final, sempre redireciona de volta para a lista de tarefas
redirect('tarefas.php');
?>