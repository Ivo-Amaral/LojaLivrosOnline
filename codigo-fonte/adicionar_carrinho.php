<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id_livro = (int) $_POST["id_livro"];

    if (!isset($_SESSION["carrinho"])) {
        $_SESSION["carrinho"] = [];
    }

    if (isset($_SESSION["carrinho"][$id_livro])) {

        $_SESSION["carrinho"][$id_livro]++;

    } else {

        $_SESSION["carrinho"][$id_livro] = 1;
    }
}

header("Location: livros.php");
exit;
?>