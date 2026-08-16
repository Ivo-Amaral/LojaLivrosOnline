<?php

session_start();

require_once "conexao.php";

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit;
}

$carrinho = $_SESSION["carrinho"] ?? [];

$total = 0;

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Carrinho</title>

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

    <h2>Carrinho de compras</h2>

    <?php if (empty($carrinho)): ?>

        <div class="card">

            <p>
                Seu carrinho está vazio.
            </p>

            <a href="livros.php">
                Ver livros
            </a>

        </div>

    <?php else: ?>

        <?php foreach ($carrinho as $id_livro => $quantidade): ?>

            <?php

            $sql = "SELECT *
                    FROM LIVRO
                    WHERE id_livro = ?";

            $stmt = mysqli_prepare(
                $conexao,
                $sql
            );

            mysqli_stmt_bind_param(
                $stmt,
                "i",
                $id_livro
            );

            mysqli_stmt_execute($stmt);

            $resultado = mysqli_stmt_get_result($stmt);

            $livro = mysqli_fetch_assoc($resultado);

            if (!$livro) {
                continue;
            }

            $subtotal =
                $livro["preco_livro"] * $quantidade;

            $total += $subtotal;

            ?>

            <div class="card">

                <h2>
                    <?php
                    echo htmlspecialchars(
                        $livro["titulo_livro"]
                    );
                    ?>
                </h2>

                <p>
                    <strong>Autor:</strong>

                    <?php
                    echo htmlspecialchars(
                        $livro["autor_livro"]
                    );
                    ?>
                </p>

                <p>
                    <strong>Preço:</strong>

                    R$
                    <?php
                    echo number_format(
                        $livro["preco_livro"],
                        2,
                        ",",
                        "."
                    );
                    ?>
                </p>

                <p>
                    <strong>Quantidade:</strong>

                    <?php echo $quantidade; ?>
                </p>

                <p>
                    <strong>Subtotal:</strong>

                    R$
                    <?php
                    echo number_format(
                        $subtotal,
                        2,
                        ",",
                        "."
                    );
                    ?>
                </p>

            </div>

        <?php endforeach; ?>


        <div class="card">

            <p class="total">

                Total:

                R$
                <?php
                echo number_format(
                    $total,
                    2,
                    ",",
                    "."
                );
                ?>

            </p>


            <form
                action="finalizar_pedido.php"
                method="POST"
            >

                <button type="submit">
                    Finalizar pedido
                </button>

            </form>

        </div>

    <?php endif; ?>


    <a href="livros.php">
        Continuar comprando
    </a>

</div>

</body>

</html>