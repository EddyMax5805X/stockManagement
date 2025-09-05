<?php 
    require_once '\xampp\htdocs\EdnilsonP_EPI_Project\login\users\controller\verifyAccess.php';
    require_once '../controller/controllerVendas.php';
    $vendas = listVendas();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendas</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="\EdnilsonP_EPI_Project\patterns/css/theme.css">
    <link rel="stylesheet" href="\EdnilsonP_EPI_Project\patterns/css/listPattern.css">
    <style>
        header nav ul .a2 a {
            font-weight: 900 !important;
            color: var(--accent) !important;
            text-decoration: underline 2px !important;
        }
    </style>
</head>
<body>
    <?php require_once '/xampp/htdocs/EdnilsonP_EPI_Project/patterns/html/header.php'; ?>
    <?php require_once '/xampp/htdocs/EdnilsonP_EPI_Project/patterns/html/sidebar.php'; ?>

    <main>
        <div class="header">
            <a href="addVenda.php"><button class="buttons submit"><i class="fa-solid fa-plus"></i> Registar Venda</button></a>
            <h2>Listagem de Vendas</h2>
        </div>

        <div class="table-wrapper" role="region" aria-live="polite" aria-relevant="all" aria-atomic="true">
            <table border="1" aria-describedby="table-caption" role="table" width="100%" cellspacing="0">
                <caption id="table-caption" class="sr-only">Lista de Vendas</caption>
                <thead>
                    <tr>
                        <th scope="col">ID Venda</th>
                        <th scope="col">Nome do Produto</th>
                        <th scope="col">Quantidade</th>
                        <th scope="col">Valor Total</th>
                        <th scope="col">Nome do Usuário</th>
                        <th scope="col">Operações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($vendas && is_array($vendas) && count($vendas) > 0) {
                        foreach ($vendas as $venda) {
                            $itens = getItensVendaComProduto($venda->getID());
                            $nomeUsuario = getNomeUsuario($venda->getUser());
                            if (count($itens) > 0) {
                                foreach ($itens as $item) {
                                    echo "<tr>";
                                    echo "<td>" . htmlspecialchars($venda->getID()) . "</td>";
                                    echo "<td>" . htmlspecialchars($item['nome_produto']) . "</td>";
                                    echo "<td>" . htmlspecialchars($item['quantidade']) . "</td>";
                                    echo "<td>MZN " . number_format($venda->getValorTotal(), 2, ',', '.') . "</td>";
                                    echo "<td>" . htmlspecialchars($nomeUsuario) . "</td>";
                                    echo "<td><a href='viewVenda.php?id=" . $venda->getID() . "'>Detalhes/Ações</a></td>";
                                    echo "</tr>";
                                }
                            } else {
                                // Caso não tenha itens, exibe a venda com campos vazios
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($venda->getID()) . "</td>";
                                echo "<td colspan='2'>Sem itens</td>";
                                echo "<td>MZN " . number_format($venda->getValorTotal(), 2, ',', '.') . "</td>";
                                echo "<td>" . htmlspecialchars($nomeUsuario) . "</td>";
                                echo "<td><a href='viewVenda.php?id=" . $venda->getID() . "'>Detalhes/Ações</a></td>";
                                echo "</tr>";
                            }
                        }
                    } else {
                        echo "<tr><td colspan='6' class='no-results'>Nenhuma venda encontrada.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>
    <?php require_once '/xampp/htdocs/EdnilsonP_EPI_Project/patterns/html/footer.php'; ?>
    <script src="../../resources/jquery-3.7.1.min.js"></script>
    <script src="/EdnilsonP_EPI_Project/patterns\js\sidebar.js"></script>
    <script src="\EdnilsonP_EPI_Project\patterns\js\overlay.js"></script>
</body>
</html>