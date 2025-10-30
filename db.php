<?php

session_start();

// PARTE 2: Conexão com o banco de dados
$db_host = 'localhost';
$db_user = 'root';
$db_pass = ''; 
$db_name = 'login';

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$conn) {
    die("Falha na conexão com o banco de dados: " . mysqli_connect_error());
}

function redirect($url) {
    header("Location: " . $url);
    exit();
}
// Não coloque o fechamento do PHP aqui!