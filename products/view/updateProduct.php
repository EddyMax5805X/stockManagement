<?php
require_once "../controller/controllerProducts.php";
    require_once "../../login/users/controller/verifyAccess.php";

    if (!hasAccess([1])) {
        echo "<script>
            alert('Acesso restrito ao administrador.')
            window.location.href = 'viewProduct.php';
        </script>";
        exit();
    }

$product = searchProductID($_GET["id"]);


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="../../patterns/css/formPattern.css">
    <link rel="stylesheet" href="../../patterns/css/visualizePattern.css">
    <title>Atualizar Produto</title>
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
            <legend>Formulário de Atualização de Produtos</legend>
            <input type="hidden" name="id" id="id" value="<?php echo $product->getID() ?>">
            <div class="divs">
                <div class="left">
                    <div class="input-group">
                        <input type="text" name="nome" id="nome" placeholder="..." value="<?php echo $product->getNome() ?>" required>
                        <label for="nome">Nome do Produto</label>
                    </div>
                    <div class="input-group">
                        <select name="categoria" id="categoria" required>
                            <?php 
                                $current = (string) $product->getCategoria();
                                $categorias = ['Headsets', 'Headphones', 'Smartwatches', 'Celulares', 'Etc...'];
                                $found = in_array($current, $categorias, true);
                            ?>
                            <option value="" <?= $found ? '' : 'selected' ?> hidden>Seleccione uma opção...</option>
                            <?php foreach ($categorias as $cat): ?>
                                <?php $sel = ($cat === $current) ? ' selected' : ''; ?>
                                <option value="<?= htmlspecialchars($cat, ENT_QUOTES, 'UTF-8') ?>" <?= $sel ?>>
                                    <?= htmlspecialchars($cat, ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <label for="categoria">Categoria</label>
                    </div>
                    <div class="input-group">
                        <input type="number" step="any" name="precoCusto" id="precoCusto" placeholder="..." value="<?php echo $product->getPrecoCusto() ?>" required>
                        <label for="precoCusto">Preço de Compra</label>
                    </div>
                    <div class="input-group">
                        <input type="number" step="any" name="precoVenda" id="precoVenda" placeholder="..." value="<?php echo $product->getPrecoVenda() ?>"required>
                        <label for="precoVenda">Preço de Venda</label>
                    </div>
                    <div class="input-group">
                        <select name="unidadeMedida" id="unidadeMedida" required>
                            <?php 
                                $current = (string) $product->getUnidadeMedida();
                                $unidadesM = ['Litros (l)', 'Metros (m)', 'Gramas (g)', 'Kilogramas (kg)', 'Unidades', 'Pares'];
                                $found = in_array($current, $unidadesM, true);
                            ?>
                            <option value="" <?= $found ? '' : 'selected' ?> hidden>Seleccione uma opção...</option>
                            <?php foreach ($unidadesM as $uM): ?>
                                <?php $sel = ($uM === $current) ? ' selected' : ''; ?>
                                <option value="<?= htmlspecialchars($uM, ENT_QUOTES, 'UTF-8') ?>" <?= $sel ?>>
                                    <?= htmlspecialchars($uM, ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <label for="unidadeMedida">Unidade de Medida</label>
                    </div>
                </div>

                <div class="right">
                    <div class="input-group">
                        <input type="number" step="any" name="stockAtual" id="stockAtual" placeholder="..." value="<?php echo $product->getStockAtual() ?>" required>
                        <label for="stockAtual">Stock Atual</label>
                    </div>
                    <div class="input-group">
                        <input type="number" step="any" name="stockMinimo" id="stockMinimo" value="<?php echo $product->getStockMinimo() ?>" placeholder="...">
                        <label for="stockMinimo">Stock Mínimo</label>
                    </div>
                    <div class="radio-group">
                        <label for="">Está activo?</label><br>
                        <input type="radio" name="isActive" id="trueActive" <?php echo ($product->getIsActive()) ? 'checked' : '' ?> required> <label for="trueActive">Sim!</label>
                        <input type="radio" name="isActive" id="falseActive" <?php echo (!$product->getIsActive()) ? 'checked' : '' ?>> <label for="falseActive">Não!</label>
                    </div>
                    <div class="input-group">
                        <textarea name="descricao" id="descricao" placeholder="..."><?php echo $product->getDescricao() ?></textarea>
                        <label for="descricao">Descrição</label>
                    </div>
                </div>
            </div>
            <div class="buttons-group">
                <input type="button" value="Cancelar" class="buttons clean" onclick="window.location.href='listProducts.php'">
                <input type="reset" value="Limpar" class="buttons clean">
                <input type="button" value="Submeter" class="buttons submit">
            </div>
            <input type="checkbox" name="isUpdate" id="isUpdate" checked hidden>
        </form>
    </main>

    <?php require_once "../../patterns/html/footer.php" ?>
    <script src="../../resources/jquery-3.7.1.min.js"></script>
    <script src="../../patterns/js/sidebar.js"></script>
    <script src="../js/addProduct.js"></script>
</body>

</html>