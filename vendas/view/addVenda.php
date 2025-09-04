<?php 
    require_once '\xampp\htdocs\EdnilsonP_EPI_Project\products\controller\controllerProducts.php';
    require_once '\xampp\htdocs\EdnilsonP_EPI_Project\login\users\controller\verifyAccess.php';
    $products = listProducts();
    $products = array_map(function($p) { 
        if (!$p->getIsActive()) {
            return;
        }
        return "<option value='{$p->getID()}'>{$p->getNome()}</option>"; 
    }, $products);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="../../patterns/css/formPattern.css">
    <link rel="stylesheet" href="../../patterns/css/visualizePattern.css">
    <title>Registar Produto</title>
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
    <?php require_once "../../patterns/html/header.php"; ?>
    <?php require_once "../../patterns/html/sidebar.php" ?>

    <main>
        <form method="post">
            <legend>Formulário de Registo de Vendas</legend>

            <div class="divs">
                <div class="left">
                    <div class="input-group">
                        <select name="nome" id="nome">
                            <option value="" selected hidden>Seleccione uma opção...</option>
                            <?php echo implode("\n", $products) ?>
                        </select>
                        <label for="nome">Nome do Produto</label>
                    </div>
                    <div class="input-group">
                        <select name="categoria" id="categoria" required>
                            <option value="" selected hidden>Seleccione uma opção...</option>
                            <option value="Headsets">Headsets</option>
                            <option value="Headphones">Headphones</option>
                            <option value="Smartwatches">Smartwatches</option>
                            <option value="Celulares">Celulares</option>
                            <option value="Etc...">Etc...</option>
                        </select>
                        <label for="categoria">Categoria</label>
                    </div>
                    <div class="input-group">
                        <input type="number" step="any" name="precoCusto" id="precoCusto" placeholder="..." required>
                        <label for="precoCusto">Preço de Compra</label>
                    </div>
                    <div class="input-group">
                        <input type="number" step="any" name="precoVenda" id="precoVenda" placeholder="..." required>
                        <label for="precoVenda">Preço de Venda</label>
                    </div>
                    <div class="input-group">
                        <select name="unidadeMedida" id="unidadeMedida" required>
                            <option value="" selected hidden>Seleccione uma opção...</option>
                            <option value="Litros (l)">Litros (l)</option>
                            <option value="Metros (m)">Metros (m)</option>
                            <option value="Gramas (g)">Gramas (g)</option>
                            <option value="Kilogramas (kg)">Kilogramas (kg)</option>
                            <option value="Unidades">Unidades</option>
                            <option value="Pares">Pares</option>
                        </select>
                        <label for="unidadeMedida">Unidade de Medida</label>
                    </div>
                </div>

                <div class="right">
                    <div class="input-group">
                        <input type="number" step="any" name="stockAtual" id="stockAtual" placeholder="..." required>
                        <label for="stockAtual">Stock Atual</label>
                    </div>
                    <div class="input-group">
                        <input type="number" step="any" name="stockMinimo" id="stockMinimo" placeholder="...">
                        <label for="stockMinimo">Stock Mínimo</label>
                    </div>
                    <div class="radio-group">
                        <label for="">Está activo?</label><br>
                        <input type="radio" name="isActive" id="trueActive" value="true" required checked> <label for="trueActive">Sim!</label>
                        <input type="radio" name="isActive" id="falseActive" value="false"> <label for="falseActive">Não!</label>
                    </div>
                    <div class="input-group">
                        <textarea name="descricao" id="descricao" placeholder="..."></textarea>    
                        <label for="descricao">Descrição</label>               
                    </div>
                    <input type="checkbox" name="isUpdate" id="isUpdate" hidden>
                </div>
            </div>
            <div class="buttons-group">
                <input type="reset" value="Limpar" class="buttons clean">
                <input type="button" value="Submeter" class="buttons submit">
            </div>
        </form>
    </main>

    <?php require_once "../../patterns/html/footer.php" ?>
    <script src="../../resources/jquery-3.7.1.min.js"></script>
    <script src="../../patterns/js/sidebar.js"></script>
    <script src="../js/addProduct.js"></script>
</body>

</html>