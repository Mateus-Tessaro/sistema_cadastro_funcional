<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Novo Produto</title>
</head>
<body>
    <h1>Cadastrar Produto</h1>
    <form action="salvar.php" method="POST">
        <label>Nome:</label>
        <br>
        <input type="text" name="nome" require>
        <br>
        <label>Preço:</label>
        <br>
        <input type="text" name="preco" require>
        <br>
        <label>Quantidade:</label>
        <br>
        <input type="text" name="quantidade" require>
        <br><br>
        <button type="submit">Cadastrar</button>
    </form>
    <a href="index.php">Página de produtos</a>
</body>
</html>