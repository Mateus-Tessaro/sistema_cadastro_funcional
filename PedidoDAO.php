<?php

require_once 'Conexao.php';

class PedidoDAO {

    // Cria um atributo private da conexão
    private $conexao;

    // Método construtor
    public function __construct() {
        $banco = new Conexao();
        $this->conexao = $banco->conectar();
    }

    // Método para cadastrar pedido
    public function cadastrar($idproduto, $quantidade) {

        $sqlInsert = "INSERT INTO pedidos (produto_id, quantidade)
                      VALUES (:idproduto, :quantidade)";

        $comandoInsert = $this->conexao->prepare($sqlInsert);

        $comandoInsert->execute([
            "idproduto" => $idproduto,
            "quantidade" => $quantidade
        ]);
    }

}

?>