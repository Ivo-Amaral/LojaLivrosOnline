<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit;
}

$id_pedido = isset($_GET["id"])
    ? (int) $_GET["id"]
    : 0;

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Pedido realizado</title>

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

        <h2>Pedido realizado com sucesso!</h2>

        <div class="mensagem">

            <p>
                Sua compra foi finalizada com sucesso.
            </p>

        </div>

        <p>
            <strong>Número do pedido:</strong>

            <?php echo $id_pedido; ?>
        </p>

        <br>

        <a href="livros.php">
            Voltar para os livros
        </a>

        <br><br>

        <a href="pedidos.php">
            Ver meus pedidos
        </a>

    </div>

</div>

</body>

</html>