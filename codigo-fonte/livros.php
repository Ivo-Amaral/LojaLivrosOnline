<?php

session_start();

require_once "conexao.php";

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit;
}

$sql = "SELECT * FROM LIVRO ORDER BY titulo_livro";

$resultado = mysqli_query($conexao, $sql);

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Livros</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="container">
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

        <h1>Livros disponíveis</h1>

        <p>
            Bem-vindo,
            <?php echo htmlspecialchars($_SESSION["nome_usuario"]); ?>!
        </p>

        <hr>

        <?php while ($livro = mysqli_fetch_assoc($resultado)): ?>

            <div class="livro">

                <h2>
                    <?php echo htmlspecialchars($livro["titulo_livro"]); ?>
                </h2>

                <p>
                    Autor:
                    <?php echo htmlspecialchars($livro["autor_livro"]); ?>
                </p>

                <p>
                    Preço:
                    R$
                    <?php echo number_format(
                        $livro["preco_livro"],
                        2,
                        ",",
                        "."
                    ); ?>
                </p>

                <p>
                    Estoque:
                    <?php echo $livro["estoque_livro"]; ?>
                </p>

                <?php if ($livro["estoque_livro"] > 0): ?>

                    <form action="adicionar_carrinho.php" method="POST">

                        <input
                            type="hidden"
                            name="id_livro"
                            value="<?php echo $livro["id_livro"]; ?>"
                        >

                        <button type="submit">
                            Adicionar ao carrinho
                        </button>

                    </form>

                <?php else: ?>

                    <p>Livro indisponível.</p>

                <?php endif; ?>

            </div>

            <hr>

        <?php endwhile; ?>

        <a href="carrinho.php">
            Ver carrinho
        </a>

        <br><br>

        <a href="painel.php">
            Voltar
        </a>

        <br><br>

        <a href="logout.php">
            Sair
        </a>

        </div>
</body>

</html>