<?php

require_once "conexao.php";

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nome = trim($_POST["nome"]);
    $email = trim($_POST["email"]);
    $senha = $_POST["senha"];

    if ($nome === "" || $email === "" || $senha === "") {
        $mensagem = "Preencha todos os campos.";
    } else {

        // Verifica se o e-mail já existe
        $sql_verificar = "SELECT id_usuario 
                          FROM USUARIO 
                          WHERE email_usuario = ?";

        $stmt = mysqli_prepare($conexao, $sql_verificar);

        mysqli_stmt_bind_param(
            $stmt,
            "s",
            $email
        );

        mysqli_stmt_execute($stmt);

        $resultado = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($resultado) > 0) {

            $mensagem = "Este e-mail já está cadastrado.";

        } else {

            $senha_hash = password_hash(
                $senha,
                PASSWORD_DEFAULT
            );

            $sql = "INSERT INTO USUARIO
                    (nome_usuario, email_usuario, senha_usuario)
                    VALUES (?, ?, ?)";

            $stmt = mysqli_prepare($conexao, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "sss",
                $nome,
                $email,
                $senha_hash
            );

            if (mysqli_stmt_execute($stmt)) {
                $mensagem = "Cadastro realizado com sucesso.";
            } else {
                $mensagem = "Erro ao realizar cadastro.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Cadastro</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<header>
    <h1>Loja de Livros Online</h1>
</header>

<div class="container">

    <div class="card">

        <h2>Criar conta</h2>

        <?php if ($mensagem !== ""): ?>

            <div class="mensagem">
                <?php echo htmlspecialchars($mensagem); ?>
            </div>

        <?php endif; ?>

        <form method="POST">

            <label>Nome:</label>

            <input
                type="text"
                name="nome"
                required
            >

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
                Cadastrar
            </button>

        </form>

        <br>

        <a href="login.php">
            Já tenho uma conta
        </a>

    </div>

</div>

</body>
</html>