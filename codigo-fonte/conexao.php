<?php

$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "loja_livros";

$conexao = mysqli_connect($servidor, $usuario, $senha, $banco, 3307);

if (!$conexao) {
    die("Erro na conexão com o banco de dados: " . mysqli_connect_error());
}

mysqli_set_charset($conexao, "utf8mb4");
?>