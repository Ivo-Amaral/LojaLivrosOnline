<?php

session_start();

require_once "conexao.php";

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"]);
    $senha = $_POST["senha"];

    $sql = "SELECT
                id_usuario,
                nome_usuario,
                email_usuario,
                senha_usuario
            FROM USUARIO
            WHERE email_usuario = ?";

    $stmt = mysqli_prepare($conexao, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "s",
        $email
    );

    mysqli_stmt_execute($stmt);

    $resultado = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($resultado) === 1) {

        $usuario = mysqli_fetch_assoc($resultado);

        if (
            password_verify(
                $senha,
                $usuario["senha_usuario"]
            )
        ) {

            $_SESSION["id_usuario"] =
                $usuario["id_usuario"];

            $_SESSION["nome_usuario"] =
                $usuario["nome_usuario"];

            header("Location: painel.php");
            exit;

        } else {

            $mensagem = "E-mail ou senha incorretos.";
        }

    } else {

        $mensagem = "E-mail ou senha incorretos.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <header>
        <h1>Loja de Livros Online</h1>
    </header>

    <div class="container">

        <div class="card">

            <h2>Entrar</h2>

            <?php if ($mensagem !== ""): ?>

                <div class="erro">
                    <?php echo htmlspecialchars($mensagem); ?>
                </div>

            <?php endif; ?>

            <form method="POST">

                <label>E-mail:</label>

                <input
                    type="email"
                    name="email"
                    required
                >

                <label>Senha:</label>

                <input
                    type="password"
                    name="senha"
                    required
                >

                <button type="submit">
                    Entrar
                </button>

            </form>

            <br>

            <a href="cadastro.php">
                Criar conta
            </a>

        </div>

    </div>

</body>
</html>