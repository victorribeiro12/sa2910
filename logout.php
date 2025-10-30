<?php
require_once 'db.php';

// Limpa todas as variáveis da sessão
$_SESSION = [];

// Destrói a sessão
session_destroy();

// Redireciona para a página de login
redirect('login.php');
?>