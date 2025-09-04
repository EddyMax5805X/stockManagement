<?php 
    require_once '../model/itemVenda.php';
    require_once '../model/venda.php';
    require_once '\xampp\htdocs\EdnilsonP_EPI_Project\products\model\product.php';
    require_once '../../DBConnection.php';

    $conexao = connectDB();
    $answer = new stdClass();

    // ------- Vendas -------
    function listVendas() {
        global $conexao;
        $sql = "SELECT * FROM venda";
        $vendas = array();
        $ps = mysqli_query($conexao, $sql);

        if ($ps) {
            while ($rs = mysqli_fetch_assoc($ps)) {
                $venda = new Venda($rs['id_venda'], $rs['id_user'], $rs['data_venda'], $rs['valor_total'], $rs['desconto']);
                array_push($vendas, $venda);
            }
            return $vendas;
        } else {
            return false;
        }
    }

    function addVenda($venda) {
        global $conexao, $answer;
        try {
            $sql = "INSERT INTO venda VALUES ({$venda->getID()}, {$venda->getUser()}, '{$venda->getData()}', {$venda->getValorTotal()}, {$venda->getDescontoTotal()})";
            return mysqli_query($conexao, $sql);
        } catch (Exception $e) {
            $answer->errAdd = "ERRO: $e";
        }
    }

    function updateVenda($venda) {
        global $conexao, $answer;
        try {
            $sql = "UPDATE venda SET valor_total={$venda->getValorTotal()}, desconto={$venda->getDescontoTotal()} WHERE id_venda={$venda->getID()}";
            return mysqli_query($conexao, $sql);
        } catch(Exception $e) {
            $answer->errUpdate = "ERRO: $e";
        }
    }

    function searchVenda($id) {
        global $conexao, $answer;
        try {
            $sql = "SELECT * FROM venda"; //enddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddd
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    

    // ---------- Itens Venda ----------
    function addItemVenda($item) {
        global $conexao, $answer;
        try {
            $sql = "INSERT INTO item_venda VALUES ({$item->getIDIV()}, {$item->getVenda()}, {$item->getProduto()}, {$item->getQtd()}, {$item->getPrecoUnitario()}, {$item->getDescontoItem()}, {$item->getSubtotalItem()})";
            return mysqli_query($conexao, $sql);
        } catch (Exception $e) {
            $answer->errAdd = "ERRO: $e";
        }
    }

    function searchItemVenda($id) {
        
    }
?>