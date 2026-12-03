<?php
require_once "ProdutoDAO.php";

$idEnviado = $_GET["id"];

$produtoDAO = new ProdutoDAO();

$informacoes = $produtoDAO -> buscarPorId($idEnviado);

if(!$informacoes){
    exit("Produto não encontrado!");
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar <?=$informacoes["nome"]?></title>
</head>
<body>

    <h1>Editar Produto</h1>

    <form action="atualizar.php" method="POST">

        <label for="nome">Nome</label>
        <br>
        <input type="text" id="nome" name="nome"
        value="<?=$informacoes["nome"]?>" required>

        <br><br>

        <label for="preco">Preço</label>
        <br>
        <input type="number" id="preco" name="preco"
        step="0.01" value="<?=$informacoes["preco"]?>" required>

        <br><br>

        <label for="quantidade">Quantidade</label>
        <br>
        <input type="number" id="quantidade" name="quantidade"
        value="<?=$informacoes["quantidade"]?>" required>

        <input type="hidden" name="id"
        value="<?=$informacoes["id"]?>">

        <br><br>

        <button type="submit">Atualizar</button>


    </form>

</body>
</html>