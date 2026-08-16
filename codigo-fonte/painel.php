<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {

    header("Location: login.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Painel</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<header>
    <h1>Loja de Livros Online</h1>
</header>

<nav>

    <a href="painel.php">
        Início
    </a>

    <a href="livros.php">
        Livros
    </a>

    <a href="carrinho.php">
        Carrinho
    </a>

    <a href="pedidos.php">
        Meus pedidos
    </a>

    <a href="logout.php">
        Sair
    </a>

</nav>

<div class="container">

    <div class="card">

        <h2>
            Bem-vindo,
            <?php
            echo htmlspecialchars(
                $_SESSION["nome_usuario"]
            );
            ?>!
        </h2>

        <p>
            Escolha uma opção no menu acima.
        </p>

    </div>

</div>

</body>
</html>