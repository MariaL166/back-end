<?php

session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.html");
    exit;
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Painel | Bicho Bom</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <h1>🐾 Bicho Bom</h1>

        <h2>Bem-vindo(a), <?php echo htmlspecialchars($_SESSION["usuario"]); ?>!</h2>

        <p class="subtitulo">Você está conectado ao sistema do petshop.</p>

        <a href="cadastrar.html" class="botao">Cadastrar produto</a>
        <br><br>
        <a href="listar.php" class="botao btn-secundario">Listar produtos</a>
        <br><br>
        <a href="logout.php">🏃‍♀️‍➡️ Sair</a>

    </div>

</body>
</html>