<?php

require_once "ProdutoDAO.php";

$nome = $_POST["nome"];
$preco = $_POST["preco"];
$quantidade = $_POST["quantidade"];

if(!$nome || $preco < 0 || $quantidade < 0){
    exit("Dados inváldos");
}

$produtoDAO = new ProdutoDAO();

$produtoDAO->cadastrar($produtoId, $quantidade);

header("Location: cadastrar.php");
exit;

?>