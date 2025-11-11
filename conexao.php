<?php
// Arquivo: conexao.php

$servidor = "localhost"; // Geralmente 'localhost'
$usuario = "root"; // Altere para seu usuário do MySQL
$senha = ""; // Altere para sua senha do MySQL
$banco = "db_escola";

// Tenta estabelecer a conexão
$conexao = mysqli_connect($servidor, $usuario, $senha, $banco);

// Verifica se a conexão foi bem-sucedida
if (!$conexao) {
    die("Erro na conexão com o banco de dados: " . mysqli_connect_error());
}

// Opcional: Define o conjunto de caracteres para utf8mb4
mysqli_set_charset($conexao, "utf8mb4");

// A variável $conexao agora contém o link de conexão que será usado nas operações CRUD.
?>