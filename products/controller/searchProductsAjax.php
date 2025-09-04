<?php
require_once 'controllerProducts.php';

if (!isset($conexao) || !$conexao) {
    if (function_exists('connectDB')) {
        $conexao = connectDB();
    } else {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([], JSON_UNESCAPED_UNICODE);
        exit;
    }
}

header('Content-Type: application/json; charset=utf-8');

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$category = isset($_GET['category']) ? trim($_GET['category']) : '';
$active = isset($_GET['active']) ? trim($_GET['active']) : ''; // '' | '1' | '0'

$sql = "SELECT * FROM produto WHERE 1=1";
$params = [];
$types = "";

if ($q !== '') {
    $sql .= " AND nome_produto LIKE ?";
    $params[] = '%' . $q . '%';
    $types .= 's';
}
if ($category !== '') {
    $sql .= " AND categoria = ?";
    $params[] = $category;
    $types .= 's';
}
if ($active !== '') {
    if ($active === '1' || $active === '0') {
        $sql .= " AND ativo = ?";
        $params[] = (int)$active;
        $types .= 'i';
    }
}

$sql .= " ORDER BY nome_produto ASC";

$out = [];

$stmt = mysqli_prepare($conexao, $sql);
if ($stmt) {
    if (!empty($params)) {
        $refs = [];
        $refs[] = & $types;
        for ($i = 0; $i < count($params); $i++) {
            $refs[] = & $params[$i];
        }
        call_user_func_array([$stmt, 'bind_param'], $refs);
    }
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);

    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $out[] = [
                'id' => $row['id_produto'],
                'nome' => $row['nome_produto'],
                'categoria' => $row['categoria'],
                'precoCusto' => $row['preco_compra'],
                'precoVenda' => $row['preco_venda'],
                'unidadeMedida' => $row['unidade_medida'],
                'stockAtual' => $row['stock_atual'],
                'isActive' => (bool)$row['ativo']
            ];
        }
        mysqli_free_result($res);
    }
    mysqli_stmt_close($stmt);
}

// Retorna JSON
echo json_encode($out, JSON_UNESCAPED_UNICODE);
exit;