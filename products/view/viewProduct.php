<?php 
    require_once "../controller/controllerProducts.php";
    require_once "../../login/users/controller/verifyAccess.php";

    $product = searchProductID($_GET['id']);
    $id = $product->getID();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="../../patterns/css/visualizePattern.css">
    <title>Document</title>
    <style>
        header nav ul .a1 a {
            font-weight: 900 !important;
            color: var(--accent) !important;
            text-decoration: underline 2px !important;
        }

    </style>
</head>
<body>
    <?php require_once "../../patterns/html/loaderPUp.php" ?>
    <?php require_once "../../patterns/html/header.php" ?>
    <?php require_once "../../patterns/html/sidebar.php" ?>
    <main>
        <h2>Visualizar Produto</h2>
        <div class="divs">
            <div class="left">
                <p>ID do Produto: &nbsp; <span class="heavy"><?php echo $id ?></span></p> <hr>
                <p>Nome do Produto: &nbsp; <span class="heavy"><?php echo $product->getNome() ?></span></p> <hr>
                <p>Categoria: &nbsp; <span class="heavy"><?php echo $product->getCategoria() ?></span></p> <hr>
                <p>Preço de Compra: &nbsp; <span class="heavy"><?php echo "MZN ". number_format($product->getPrecoCusto(), 2) ?></span></p> <hr>
                <p>Preço de Venda: &nbsp; <span class="heavy"><?php echo "MZN ". number_format($product->getPrecoVenda(), 2) ?></span></p> <hr>
                <p>Está Activo? &nbsp; <span id="active" class="heavy"><?php echo ($product->getIsActive()) ? "Sim" : "Não" ?></span></p> <hr>
                <p>Data de Cadastro: &nbsp; <span class="heavy"><?php echo $product->getDataCadastro() ?></span></p>
                
            </div>
            <div class="right">
                <p>Unidade de Medida: &nbsp; <span class="heavy"><?php echo $product->getUnidadeMedida() ?></span></p> <hr>
                <p>Stock Atual: &nbsp; <span class="heavy"><?php echo $product->getStockAtual() ?></span></p> <hr>
                <p>Stock Mínimo: &nbsp; <span class="heavy"><?php echo $product->getStockMinimo() ?></span></p> <hr>
                <p>Descrição: <br> <span class="heavy"><?php echo $product->getDescricao() ?></span></p>
            </div>
        </div>
        <div class="buttons">
            <a href="listProducts.php"><button class="clean"><i class="fa-solid fa-arrow-left"></i> Voltar</button></a>
            <a href="../controller/productStatus.php?id=<?php echo $id. "&" ."isActive=true" ?>" id="togOff" style="display: none;"><button class="toggle-off"><i class="fa-solid fa-toggle-off"></i> Desativar Produto</button></a>
            <a href="../controller/productStatus.php?id=<?php echo $id. "&" ."isActive=false" ?>" id="togOn" style="display: none;"><button class="toggle-on"><i class="fa-solid fa-toggle-on"></i> Ativar Produto</button></a>
            <?php echo "<a href='updateProduct.php?id=$id' style='display: none;'><button class='submit'><i class='fa-solid fa-pen-to-square'></i> Modificar</button></a>" ?>
        </div>
    </main>
    <?php require_once "../../patterns/html/footer.php" ?>
    <script src="../../resources/jquery-3.7.1.min.js"></script>
    <script src="../js/viewProduct.js"></script>
    <script src="../../patterns/js/sidebar.js"></script>
</body>
</html>