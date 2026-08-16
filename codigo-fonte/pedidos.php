<?php

session_start();

require_once "conexao.php";

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit;
}

$id_usuario = $_SESSION["id_usuario"];

$sql = "SELECT
            PEDIDO.id_pedido,
            PEDIDO.data_pedido,
            PEDIDO.status_pedido,
            SUM(
                ITEM_PEDIDO.quantidade_item *
                ITEM_PEDIDO.preco_unitario
            ) AS total_pedido
        FROM PEDIDO

        LEFT JOIN ITEM_PEDIDO
            ON PEDIDO.id_pedido =
               ITEM_PEDIDO.id_pedido

        WHERE PEDIDO.id_usuario = ?

        GROUP BY
            PEDIDO.id_pedido,
            PEDIDO.data_pedido,
            PEDIDO.status_pedido

        ORDER BY PEDIDO.data_pedido DESC";

$stmt = mysqli_prepare(
    $conexao,
    $sql
);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $id_usuario
);

mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <title>Meus pedidos</title>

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

    <h2>Meus pedidos</h2>


    <?php if (mysqli_num_rows($resultado) === 0): ?>

        <div class="card">

            <p>
                Você ainda não realizou pedidos.
            </p>

            <a href="livros.php">
                Ver livros
            </a>

        </div>

    <?php else: ?>


        <?php while ($pedido = mysqli_fetch_assoc($resultado)): ?>

            <div class="card">

                <h2>
                    Pedido #
                    <?php echo $pedido["id_pedido"]; ?>
                </h2>


                <p>

                    <strong>Data:</strong>

                    <?php

                    echo date(
                        "d/m/Y H:i",
                        strtotime(
                            $pedido["data_pedido"]
                        )
                    );

                    ?>

                </p>


                <p>

                    <strong>Status:</strong>

                    <?php

                    echo htmlspecialchars(
                        $pedido["status_pedido"]
                    );

                    ?>

                </p>


                <p>

                    <strong>Total:</strong>

                    R$

                    <?php

                    echo number_format(
                        $pedido["total_pedido"] ?? 0,
                        2,
                        ",",
                        "."
                    );

                    ?>

                </p>

            </div>

        <?php endwhile; ?>


    <?php endif; ?>


    <a href="livros.php">
        Voltar para os livros
    </a>

</div>

</body>

</html>