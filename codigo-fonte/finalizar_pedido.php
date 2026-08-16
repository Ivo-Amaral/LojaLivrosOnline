<?php

session_start();

require_once "conexao.php";

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit;
}

$carrinho = $_SESSION["carrinho"] ?? [];

if (empty($carrinho)) {
    header("Location: carrinho.php");
    exit;
}

$id_usuario = $_SESSION["id_usuario"];

mysqli_begin_transaction($conexao);

try {

    // Criar o pedido
    $sql_pedido = "INSERT INTO PEDIDO
                   (id_usuario, status_pedido)
                   VALUES (?, 'Finalizado')";

    $stmt_pedido = mysqli_prepare(
        $conexao,
        $sql_pedido
    );

    mysqli_stmt_bind_param(
        $stmt_pedido,
        "i",
        $id_usuario
    );

    mysqli_stmt_execute($stmt_pedido);

    $id_pedido = mysqli_insert_id($conexao);


    // Percorrer os livros do carrinho
    foreach ($carrinho as $id_livro => $quantidade) {

        // Buscar livro
        $sql_livro = "SELECT *
                      FROM LIVRO
                      WHERE id_livro = ?";

        $stmt_livro = mysqli_prepare(
            $conexao,
            $sql_livro
        );

        mysqli_stmt_bind_param(
            $stmt_livro,
            "i",
            $id_livro
        );

        mysqli_stmt_execute($stmt_livro);

        $resultado = mysqli_stmt_get_result(
            $stmt_livro
        );

        $livro = mysqli_fetch_assoc(
            $resultado
        );

        if (!$livro) {
            throw new Exception(
                "Livro não encontrado."
            );
        }


        // Verificar estoque
        if ($livro["estoque_livro"] < $quantidade) {

            throw new Exception(
                "Estoque insuficiente para o livro: "
                . $livro["titulo_livro"]
            );
        }

        $preco = $livro["preco_livro"];


        // Inserir item do pedido
        $sql_item = "INSERT INTO ITEM_PEDIDO
                     (
                        quantidade_item,
                        preco_unitario,
                        id_pedido,
                        id_livro
                     )
                     VALUES (?, ?, ?, ?)";

        $stmt_item = mysqli_prepare(
            $conexao,
            $sql_item
        );

        mysqli_stmt_bind_param(
            $stmt_item,
            "idii",
            $quantidade,
            $preco,
            $id_pedido,
            $id_livro
        );

        mysqli_stmt_execute($stmt_item);


        // Atualizar estoque
        $sql_estoque = "UPDATE LIVRO
                        SET estoque_livro =
                            estoque_livro - ?
                        WHERE id_livro = ?";

        $stmt_estoque = mysqli_prepare(
            $conexao,
            $sql_estoque
        );

        mysqli_stmt_bind_param(
            $stmt_estoque,
            "ii",
            $quantidade,
            $id_livro
        );

        mysqli_stmt_execute(
            $stmt_estoque
        );
    }


    // Confirmar alterações
    mysqli_commit($conexao);

    // Limpar carrinho
    $_SESSION["carrinho"] = [];

    header(
        "Location: pedido_sucesso.php?id="
        . $id_pedido
    );

    exit;

} catch (Exception $erro) {

    mysqli_rollback($conexao);

    echo "<h1>Erro ao finalizar pedido</h1>";

    echo "<p>"
        . htmlspecialchars($erro->getMessage())
        . "</p>";

    echo '<a href="carrinho.php">
            Voltar ao carrinho
          </a>';
}
?>