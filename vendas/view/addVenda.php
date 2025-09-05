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
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Registar Venda</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="../../patterns/css/formPattern.css" />
    <link rel="stylesheet" href="../../patterns/css/visualizePattern.css" />
    <style>
        header nav ul .a2 a {
            font-weight: 900 !important;
            color: var(--accent) !important;
            text-decoration: underline 2px !important;
        }
        .input-group.desconto input {
            display: none;
        }
        .input-group.desconto input.enabled {
            display: inline-block;
        }
    </style>
</head>
<body>
    <?php require_once "../../patterns/html/loaderPUp.php" ?>
    <?php require_once "../../patterns/html/header.php"; ?>
    <?php require_once "../../patterns/html/sidebar.php" ?>

    <main>
        <form id="formVenda" method="post">
            <legend>Formulário de Registo de Vendas</legend>

            <div class="divs">
                <div class="left">
                    <div class="input-group">
                        <select name="produto" id="produto" required>
                            <option value="" selected hidden>Seleccione uma opção...</option>
                            <?php echo implode("\n", array_filter($products)) ?>
                        </select>
                        <label for="produto">Nome do Produto</label>
                    </div>
                    <div class="input-group">
                        <input type="number" step="any" name="qtd" id="qtd" placeholder="..." required min="0.01" />
                        <label for="qtd">Quantidade</label>
                    </div>
                    <div class="input-group">
                        <input type="number" step="any" name="precoUnit" id="precoUnit" placeholder="..." required min="0" />
                        <label for="precoUnit">Preço Unitário</label>
                    </div>
                    <div class="checkbox-group">
                        <input type="checkbox" name="desconto" id="desconto" /> <label for="desconto">Desconto / Promoção Aplicada?</label>
                        <br />
                        <input type="checkbox" name="porcentagem" id="porcentagem" /> <label for="porcentagem">Porcentagem (%)</label>
                    </div>
                    <div class="input-group desconto">
                        <input type="number" step="any" name="descontoItem" id="descontoItem" placeholder="..." min="0" />
                        <label for="descontoItem">Desconto por item</label>
                    </div>
                </div>

                <div class="right">
                    <h3>Detalhes da Venda</h3>
                    <div class="text-group">
                        <label>Quantidade: <span class="heavy" id="qtdText">0</span> <span id="unidadeMedida">Unidade</span></label>
                        <br />
                        <label>Preço Unitário: <span class="heavy" id="precoUnitText">0.00</span></label>
                        <br />
                        <label>Subtotal: <span class="heavy" id="subtotal">0.00</span></label>
                        <br />
                        <label><span id="descontoTipo">Valor Descontado</span>: <span class="heavy" id="descontoItemText">0.00</span></label>
                        <br />
                        <label>Total Pago: <span class="heavy" id="totalPago">0.00</span></label>
                    </div>
                </div>
            </div>
            <div class="buttons-group">
                <input type="reset" value="Limpar" class="buttons clean" />
                <input type="button" value="Submeter" class="buttons submit" />
            </div>
        </form>
    </main>

    <?php require_once "../../patterns/html/footer.php" ?>
    <script src="../../resources/jquery-3.7.1.min.js"></script>
    <script src="../../patterns/js/sidebar.js"></script>
    <script src="../js/addVenda.js"></script>

    <script>
        // Mostrar/ocultar campo descontoItem conforme checkbox desconto
        $(document).ready(function () {
            $('div.desconto').css('display', 'none');
            $('#porcentagem').css('display', 'none');
            $('label[for="porcentagem"]').css('display', 'none');

            $('#desconto').change(function () {
                if ($(this).is(':checked')) {
                    $('#descontoItem').fadeIn().focus();
                    $('div.desconto').fadeToggle();
                    $('label[for="porcentagem"]').fadeIn();
                    $('#porcentagem').fadeIn();
                } else {
                    $('#descontoItem').fadeOut().val('');
                    $('#porcentagem').prop('checked', false);
                    $('div.desconto').fadeToggle();
                    $('label[for="porcentagem"]').fadeOut();
                    $('#porcentagem').fadeOut();
                }
                atualizarValores();
            });

            $('#porcentagem').change(function () {
                atualizarValores();
                if ($(this).is(':checked')) {
                    $('#descontoTipo').text('Desconto (%)');
                } else {
                    $('#descontoTipo').text('Valor Descontado');
                }
            });

            $('#qtd, #precoUnit, #descontoItem').on('input', function () {
                atualizarValores();
            });

            $('#produto').change(function () {
                // Poderia carregar unidade de medida do produto selecionado se necessário
                // Por enquanto fixo "kg"
                $('#unidadeMedida').text('kg');
            });

            function atualizarValores() {
                let qtd = parseFloat($('#qtd').val()) || 0;
                let preco = parseFloat($('#precoUnit').val()) || 0;
                let desconto = 0;
                let descontoRaw = parseFloat($('#descontoItem').val()) || 0;
                let descontoPerc = $('#porcentagem').is(':checked');

                let subtotal = qtd * preco;
                if ($('#desconto').is(':checked')) {
                    if (descontoPerc) {
                        desconto = subtotal * (descontoRaw / 100);
                    } else {
                        desconto = descontoRaw;
                    }
                }
                if (desconto > subtotal) desconto = subtotal;

                let total = subtotal - desconto;
                if (total < 0) total = 0;

                $('#qtdText').text(qtd.toFixed(2));
                $('#precoUnitText').text('MZN '+ preco.toFixed(2));
                $('#subtotal').text('MZN '+ subtotal.toFixed(2));
                $('#descontoItemText').text('MZN '+ desconto.toFixed(2));
                $('#totalPago').text('MZN '+ total.toFixed(2));
            }
        });
    </script>
</body>
</html>