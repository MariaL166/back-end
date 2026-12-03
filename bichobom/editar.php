
<?php

include "config/conexao.php";

$id = $_GET["id"];

$sql = "SELECT * FROM tb_produtos WHERE id = $id";
$resultado = $conexao->query($sql);
$produto = $resultado->fetch(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Produto | Bicho Bom</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <h1>🐾 Bicho Bom</h1>
        <p class="subtitulo">Editar produto do estoque</p>

        <div class="formulario">

            <h2>Alterar Produto</h2>

            <form action="atualizar.php" method="POST">

                <input type="hidden" name="id"
                       value="<?php echo $produto["id"]; ?>">

                <label for="nome">Nome do produto:</label>
                <input type="text" id="nome" name="nome"
                       value="<?php echo htmlspecialchars($produto["nome"]); ?>"
                       required>

                <label for="categoria">Categoria:</label>
                <select id="categoria" name="categoria" required>

                    <option value="">Selecione uma categoria</option>

                    <option value="Rações e Petiscos"
                        <?php if ($produto["categoria"] == "Rações e Petiscos") echo "selected"; ?>>
                        Rações e Petiscos
                    </option>

                    <option value="Brinquedos"
                        <?php if ($produto["categoria"] == "Brinquedos") echo "selected"; ?>>
                        Brinquedos
                    </option>

                    <option value="Higiene e Beleza"
                        <?php if ($produto["categoria"] == "Higiene e Beleza") echo "selected"; ?>>
                        Higiene e Beleza
                    </option>

                    <option value="Acessórios e Camas"
                        <?php if ($produto["categoria"] == "Acessórios e Camas") echo "selected"; ?>>
                        Acessórios e Camas
                    </option>

                </select>

                <label for="preco">Preço de venda (R$):</label>
                <input type="number" id="preco" name="preco"
                       min="0.01" step="0.01"
                       value="<?php echo $produto["preco"]; ?>"
                       required>

                <label for="quantidade">Quantidade em estoque:</label>
                <input type="number" id="quantidade" name="quantidade"
                       min="0"
                       value="<?php echo $produto["qtd"]; ?>"
                       required>

                <button type="submit">Salvar alterações</button>

            </form>

        </div>

        <p class="rodape">
            <a href="listar.php">Voltar para a lista</a>
        </p>

    </div>

</body>
</html>