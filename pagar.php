<!-- processar_pagamento.php -->
<?php
session_start();
include_once("conexao.php");

// Verifica se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Obtém os dados do formulário
    $nome = filter_input(INPUT_POST, 'nome', FILTER_DEFAULT);
    $nome = strip_tags($nome);
    $nome = htmlspecialchars($nome , ENT_QUOTES , "utf-8");
    $email = filter_input(INPUT_POST, 'email', FILTER_DEFAULT);
    $email = strip_tags($email);
    $email = htmlspecialchars($email , ENT_QUOTES , "utf-8");
    $valor = filter_input(INPUT_POST, 'valor', FILTER_DEFAULT);
    $valor = strip_tags($valor);
    $valor = htmlspecialchars($valor , ENT_QUOTES , "utf-8");

    // Simula o pagamento
header("location:index.php");
    
    mysqli_close($conexao);
}
?>
