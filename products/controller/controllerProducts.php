<?php 
    require_once '\xampp\htdocs\EdnilsonP_EPI_Project\products\model\product.php';
    require_once '\xampp\htdocs\EdnilsonP_EPI_Project\DBConnection.php';

    $conexao = connectDB();
    date_default_timezone_set("Africa/Maputo");
	$dateTime = date("Y-m-d H:i:s");

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $dados = json_decode($_POST['dados']);
        
        $resposta = new stdClass();

        if (!$dados->isUpdate) {
            $product = new Product(
            null,
            $dados->nome,
            $dados->descricao,
            $dados->categoria,
            $dados->precoCusto,
            $dados->precoVenda,
            $dados->unidadeMedida,
            $dados->stockAtual,
            $dados->stockMinimo,
            $dados->isActive,
            NULL
        );
            $resposta->ifCreated = addProduct($product);
        } else {
            $product = new Product(
            $dados->id,
            $dados->nome,
            $dados->descricao,
            $dados->categoria,
            $dados->precoCusto,
            $dados->precoVenda,
            $dados->unidadeMedida,
            $dados->stockAtual,
            $dados->stockMinimo,
            $dados->isActive,
            NULL
        );
            $resposta->ifUpdated = updateProduct($product);
        }
        header("Content-type: application/json");
        print_r(json_encode($resposta));
    }
    
    function addProduct($product) {
        global $conexao;
        global $dateTime;
        $isActive = $product->getIsActive() ? 1 : 0;
        $sql = "INSERT INTO produto (id_produto, nome_produto, categoria, descricao, preco_compra, preco_venda, unidade_medida, stock_atual, stock_minimo, ativo, data_cadastro) VALUES (DEFAULT, '{$product->getNome()}', '{$product->getCategoria()}', '{$product->getDescricao()}', {$product->getPrecoCusto()}, {$product->getPrecoVenda()}, '{$product->getUnidadeMedida()}', {$product->getStockAtual()}, {$product->getStockMinimo()}, {$isActive}, '{$dateTime}')";
        return mysqli_query($conexao, $sql);
    }

    function listProducts() {
        global $conexao;
        $products = array();
        $sql = "SELECT * FROM produto";
        $ps = mysqli_query($conexao, $sql);
        
        if ($ps) {
            while ($rs = mysqli_fetch_assoc($ps)) {
                $product = new Product($rs['id_produto'], $rs['nome_produto'], $rs['descricao'], $rs['categoria'],  $rs['preco_compra'], $rs['preco_venda'], $rs['unidade_medida'], $rs['stock_atual'], $rs['stock_minimo'], $rs['ativo'], $rs['data_cadastro']);
                array_push($products, $product);
            }
            return $products;
        } else {
            return false;
        }
    }

    function updateProduct($product) {
        global $conexao, $dateTime;
        $isActive = $product->getIsActive() ? 1 : 0;
        $sql = "UPDATE produto SET nome_produto = '{$product->getNome()}', categoria = '{$product->getCategoria()}', descricao = '{$product->getDescricao()}', preco_compra = {$product->getPrecoCusto()}, preco_venda = {$product->getPrecoVenda()}, unidade_medida = '{$product->getUnidadeMedida()}', stock_atual = {$product->getStockAtual()}, stock_minimo = {$product->getStockMinimo()}, ativo = {$isActive} WHERE id_produto = {$product->getId()}";
        return mysqli_query($conexao, $sql);
    }

    function productStatus($id, $isActive) {
        global $conexao;
        if ($isActive == "true") { // Se o produto está ativo, desativá-lo
            $sql = "UPDATE produto SET ativo = 0 WHERE id_produto = {$id}";
        } else { // Se o produto está inativo, ativá-lo
            $sql = "UPDATE produto SET ativo = 1 WHERE id_produto = {$id}";
        }
        return mysqli_query($conexao, $sql);
    }

    function searchProductID($id) {
        global $conexao;
        $sql = "SELECT * FROM produto WHERE id_produto=$id";
        $result = mysqli_query($conexao, $sql);
        $row = mysqli_fetch_assoc($result);
            $product = new Product(
                $row['id_produto'],
                $row['nome_produto'], 
                $row['descricao'], 
                $row['categoria'],  
                $row['preco_compra'], 
                $row['preco_venda'], 
                $row['unidade_medida'], 
                $row['stock_atual'], 
                $row['stock_minimo'], 
                $row['ativo'], 
                $row['data_cadastro']
            );
        return $product;
    }

    function searchProductName($name) {
        global $conexao;
        $sql = "SELECT * FROM produto WHERE nome_produto LIKE '%{$name}%'";
        $result = mysqli_query($conexao, $sql);
        $products = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $products[] = new Product(
                $row['id_produto'],
                $row['nome_produto'], 
                $row['descricao'], 
                $row['categoria'],  
                $row['preco_compra'], 
                $row['preco_venda'], 
                $row['unidade_medida'], 
                $row['stock_atual'], 
                $row['stock_minimo'], 
                $row['ativo'], 
                $row['data_cadastro']
            );
        }
        return $products;
    }

    function searchProductCategory($category) {
        global $conexao;
        $sql = "SELECT * FROM produto WHERE categoria LIKE '{$category}%'";
        $result = mysqli_query($conexao, $sql);
        $products = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $products[] = new Product(
                $row['id_produto'],
                $row['nome_produto'], 
                $row['descricao'], 
                $row['categoria'],  
                $row['preco_compra'], 
                $row['preco_venda'], 
                $row['unidade_medida'], 
                $row['stock_atual'], 
                $row['stock_minimo'], 
                $row['ativo'], 
                $row['data_cadastro']
            );
        }
        return $products;
    }

?>