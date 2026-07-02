<?php 
$servidor = "localhost";
$usuario = "root";
$senha = "pedro33096734";
$banco = "projeto_x";

// Cria a conexão com o banco de dados
$conexao = new mysqli($servidor, $usuario, $senha, $banco);

// Verifica se houve erro na conexão
if ($conexao->connect_error) {
    // Se houver erro, redireciona para a página de erro
    header("Location: telaerro.php?error=erro_conexao");
    exit(); // Encerra o script para garantir que o código abaixo não seja executado
}

// Se a conexão foi bem-sucedida, o código continua executando normalmente
return $conexao;
?>