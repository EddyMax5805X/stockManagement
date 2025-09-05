<?php
require_once '../model/itemVenda.php';
require_once '../model/venda.php';
require_once '\xampp\htdocs\EdnilsonP_EPI_Project\products\model\product.php';
require_once '../../DBConnection.php';

$conexao = connectDB();
$answer = new stdClass();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dados = json_decode($_POST['dados']);

    $resposta = new stdClass();

    if (!$dados->isUpdate) {
        $venda = new Venda(
            null,
            $dados->user,
            date("Y-m-d H:i:s"),
            $dados->valorTotal,
            $dados->descontoTotal
        );
        $resposta->ifCreated = addVenda($venda);
        if ($resposta->ifCreated) {
            $vendaId = mysqli_insert_id($conexao);
            foreach ($dados->itens as $itemData) {
                $item = new ItemVenda(
                    null,
                    $vendaId,
                    $itemData->produto,
                    $itemData->qtd,
                    $itemData->precoUnitario,
                    $itemData->descontoItem,
                    $itemData->subtotalItem
                );
                addItemVenda($item);
            }
        }
    } else {
        $venda = new Venda(
            $dados->id,
            $dados->user,
            $dados->data,
            $dados->valorTotal,
            $dados->descontoTotal
        );
        $resposta->ifUpdated = updateVenda($venda);
    }
    header("Content-type: application/json");
    print_r(json_encode($resposta));
}

// ------- Vendas -------
function listVendas()
{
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

function addVenda($venda)
{
    global $conexao, $answer;
    try {
        $sql = "INSERT INTO venda VALUES ({$venda->getID()}, {$venda->getUser()}, '{$venda->getData()}', {$venda->getValorTotal()}, {$venda->getDescontoTotal()})";
        return mysqli_query($conexao, $sql);
    } catch (Exception $e) {
        $answer->errAdd = "ERRO: $e";
    }
}

function updateVenda($venda)
{
    global $conexao, $answer;
    try {
        $sql = "UPDATE venda SET valor_total={$venda->getValorTotal()}, desconto={$venda->getDescontoTotal()} WHERE id_venda={$venda->getID()}";
        return mysqli_query($conexao, $sql);
    } catch (Exception $e) {
        $answer->errUpdate = "ERRO: $e";
    }
}

function searchVenda($id)
{
    global $conexao, $answer;
    try {
        $sql = "SELECT * FROM venda WHERE id_venda = $id LIMIT 1";
        $result = mysqli_query($conexao, $sql);
        if ($result && $row = mysqli_fetch_assoc($result)) {
            return new Venda($row['id_venda'], $row['id_user'], $row['data_venda'], $row['valor_total'], $row['desconto']);
        } else {
            return null;
        }
    } catch (Exception $e) {
        $answer->errSearch = "ERRO: $e";
        return null;
    }
}



// ---------- Itens Venda ----------
function addItemVenda($item)
{
    global $conexao, $answer;
    try {
        $sql = "INSERT INTO item_venda VALUES ({$item->getIDIV()}, {$item->getVenda()}, {$item->getProduto()}, {$item->getQtd()}, {$item->getPrecoUnitario()}, {$item->getDescontoItem()}, {$item->getSubtotalItem()})";
        return mysqli_query($conexao, $sql);
    } catch (Exception $e) {
        $answer->errAdd = "ERRO: $e";
    }
}

function searchItemVenda($id)
{
    global $conexao, $answer;
    try {
        $sql = "SELECT * FROM item_venda WHERE id_item_venda = $id LIMIT 1";
        $result = mysqli_query($conexao, $sql);
        if ($result && $row = mysqli_fetch_assoc($result)) {
            return new ItemVenda(
                $row['id_item_venda'],
                $row['id_venda'],
                $row['id_produto'],
                $row['qtd'],
                $row['preco_unitario'],
                $row['desconto_item'],
                $row['subtotal_item']
            );
        } else {
            return null;
        }
    } catch (Exception $e) {
        $answer->errSearch = "ERRO: $e";
        return null;
    }
}

function getItensVendaComProduto($idVenda)
{
    global $conexao;
    $sql = "SELECT iv.quantidade, iv.preco_unitario * iv.quantidade AS subtotal, p.nome_produto
            FROM item_venda iv 
            JOIN produto p ON iv.id_produto = p.id_produto 
            WHERE iv.id_venda = $idVenda";
    $result = mysqli_query($conexao, $sql);
    $itens = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $itens[] = $row;
        }
    }
    return $itens;
}

function getNomeUsuario($idUser)
{
    global $conexao;
    $sql = "SELECT nome_user FROM user WHERE id_user = $idUser LIMIT 1";
    $result = mysqli_query($conexao, $sql);
    if ($result && $row = mysqli_fetch_assoc($result)) {
        return $row['nome_user'];
    }
    return "Usuário não encontrado";
}

// Função para buscar a venda pelo ID
function getVendaById($id) {
    global $conexao;
    $sql = "SELECT * FROM venda WHERE id_venda = $id LIMIT 1";
    $result = mysqli_query($conexao, $sql);
    if ($result && $row = mysqli_fetch_assoc($result)) {
        return $row;
    }
    return false;
}

// Função para obter nome do usuário pela venda
function getNomeUsuarioPorVenda($idUser) {
    global $conexao;
    $sql = "SELECT nome_user FROM user WHERE id_user = $idUser LIMIT 1";
    $result = mysqli_query($conexao, $sql);
    if ($result && $row = mysqli_fetch_assoc($result)) {
        return $row['nome_user'];
    }
    return "Usuário não encontrado";
}

// Função para obter itens da venda com nome do produto
function getItensVenda($idVenda) {
    global $conexao;
    $sql = "SELECT iv.id_item_venda, iv.quantidade, iv.preco_unitario, iv.desconto_item, iv.subtotal_item, p.nome_produto
            FROM item_venda iv
            JOIN produto p ON iv.id_produto = p.id_produto
            WHERE iv.id_venda = $idVenda";
    $result = mysqli_query($conexao, $sql);
    $itens = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $itens[] = $row;
        }
    }
    return $itens;
}