<?php 
    require_once '\xampp\htdocs\EdnilsonP_EPI_Project\login\users\controller\verifyAccess.php';
    require_once '../controller/controllerVendas.php';

    if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('ID da venda não fornecido.'); window.location.href='listVendas.php';</script>";
    exit();
}

$idVenda = intval($_GET['id']);

$venda = getVendaById($idVenda);
if (!$venda) {
    echo "<script>alert('Venda não encontrada.'); window.location.href='listVendas.php';</script>";
    exit();
}

$nomeUsuario = getNomeUsuarioPorVenda($venda['id_user']);
$itensVenda = getItensVenda($idVenda);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Visualizar Venda #<?php echo htmlspecialchars($idVenda); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="\EdnilsonP_EPI_Project\patterns/css/visualizePattern.css" />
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
        <h2>Detalhes da Venda #<?php echo htmlspecialchars($idVenda); ?></h2>

        <section class="venda-info">
            <p><strong>ID da Venda:</strong> <?php echo htmlspecialchars($venda['id_venda']); ?></p>
            <p><strong>Data da Venda:</strong> <?php echo htmlspecialchars($venda['data_venda']); ?></p>
            <p><strong>Valor Total:</strong> MZN <?php echo number_format($venda['valor_total'], 2, ',', '.'); ?></p>
            <p><strong>Desconto:</strong> MZN <?php echo number_format($venda['desconto'], 2, ',', '.'); ?></p>
            <p><strong>Usuário:</strong> <?php echo htmlspecialchars($nomeUsuario); ?></p>
        </section>

        <section class="itens-venda">
            <h3>Itens da Venda</h3>
            <?php if (count($itensVenda) > 0): ?>
                <table border="1" width="100%" cellspacing="0" cellpadding="5" aria-describedby="itens-caption">
                    <caption id="itens-caption" class="sr-only">Itens da venda #<?php echo htmlspecialchars($idVenda); ?></caption>
                    <thead>
                        <tr>
                            <th>ID Item</th>
                            <th>Produto</th>
                            <th>Quantidade</th>
                            <th>Preço Unitário</th>
                            <th>Desconto</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($itensVenda as $item): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item['id_item_venda']); ?></td>
                                <td><?php echo htmlspecialchars($item['nome_produto']); ?></td>
                                <td><?php echo htmlspecialchars($item['quantidade']); ?></td>
                                <td>MZN <?php echo number_format($item['preco_unitario'], 2, ',', '.'); ?></td>
                                <td>MZN <?php echo number_format($item['desconto_item'], 2, ',', '.'); ?></td>
                                <td>MZN <?php echo number_format($item['subtotal_item'], 2, ',', '.'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>Esta venda não possui itens cadastrados.</p>
            <?php endif; ?>
        </section>

        <div class="buttons">
            <a href="listVendas.php"><button class="clean"><i class="fa-solid fa-arrow-left"></i> Voltar</button></a>
        </div>
    </main>

    <?php require_once '/xampp/htdocs/EdnilsonP_EPI_Project/patterns/html/footer.php'; ?>
    
    <script src="../../resources/jquery-3.7.1.min.js"></script>
    <script src="/EdnilsonP_EPI_Project/patterns\js\sidebar.js"></script>
    <script src="\EdnilsonP_EPI_Project\patterns\js\overlay.js"></script>
</body>
</html>