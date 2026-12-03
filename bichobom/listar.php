<?php

include "config/conexao.php";

$sql = "SELECT * FROM tb_produtos";
$resultado = $conexao->query($sql);

?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Produtos | Bicho Bom</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <h1>🐾 Bicho Bom</h1>
        <p class="subtitulo">Produtos cadastrados no petshop</p>

        <div class="formulario">

            <h2>Lista de Produtos</h2>
            <form action="listar.php" method="GET">
                <input type="text" name="pesquisa"
                       placeholder="Digite o nome do produto (ex: ração, coleira...)">
                <button type="submit">Pesquisar</button>
                <a href="listar.php" class="botao btn-secundario">Limpar</a>
                <br><br>
            </form>

            <table>
                <tr>
                    <th>ID</th>
                    <th>Imagem</th>
                    <th>Produto</th>
                    <th>Categoria</th>
                    <th>Preço</th>
                    <th>Quantidade</th>
                    <th>Ação</th>
                </tr>

                <?php while ($produto = $resultado->fetch(PDO::FETCH_ASSOC)) { ?>

                    <tr>
                        <td><?php echo $produto["id"]; ?></td>
                        <td>
                            <?php if ($produto["imagem"]): ?>
                                <img width="70px" height="70px" src="uploads/<?= $produto["imagem"] ?>" alt="Foto do produto">
                            <?php else: ?>
                                <span>Sem imagem</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($produto["nome"]); ?></td>
                        <td><?php echo htmlspecialchars($produto["categoria"]); ?></td>
                        <td>R$ <?php echo number_format($produto["preco"], 2, ",", "."); ?></td>
                        <td><?php echo $produto["qtd"]; ?></td>
                        <td>
                            <a href="editar.php?id=<?php echo $produto["id"]; ?>">
                                Editar
                            </a> |
                            <a href="excluir.php?id=<?php echo $produto["id"]; ?>"
                               onclick="return confirm('Deseja mesmo excluir este produto do Bicho Bom?')">
                                Excluir
                            </a>
                        </td>
                    </tr>

                <?php } ?>

            </table>

            <a href="cadastrar.html" class="botao">Cadastrar novo produto</a>

        </div>

    </div>

</body>
</html>