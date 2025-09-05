$(document).ready(function () {
    $(".submit").click(function (event) {
        event.preventDefault();

        // Obter dados do formulário
        let produtoId = $("#produto").val();
        let qtd = parseFloat($("#qtd").val());
        let precoUnit = parseFloat($("#precoUnit").val());
        let descontoAplicado = $("#desconto").is(":checked");
        let descontoPorcentagem = $("#porcentagem").is(":checked");
        let descontoRaw = parseFloat($("#descontoItem").val()) || 0;

        if (!produtoId) {
            alert("Por favor, selecione um produto.");
            return;
        }
        if (isNaN(qtd) || qtd <= 0) {
            alert("Por favor, informe uma quantidade válida.");
            return;
        }
        if (isNaN(precoUnit) || precoUnit < 0) {
            alert("Por favor, informe um preço unitário válido.");
            return;
        }
        if (descontoAplicado) {
            if (descontoRaw < 0) {
                alert("O desconto não pode ser negativo.");
                return;
            }
        } else {
            descontoRaw = 0;
        }

        let subtotal = qtd * precoUnit;
        let descontoItem = descontoAplicado
            ? (descontoPorcentagem ? subtotal * (descontoRaw / 100) : descontoRaw)
            : 0;
        if (descontoItem > subtotal) descontoItem = subtotal;

        let totalPago = subtotal - descontoItem;


        let venda = {
            isUpdate: false,
            user: 1,
            valorTotal: totalPago,
            descontoTotal: descontoItem,
            itens: [
                {
                    produto: parseInt(produtoId),
                    qtd: qtd,
                    precoUnitario: precoUnit,
                    descontoItem: descontoItem,
                    subtotalItem: subtotal - descontoItem,
                },
            ],
        };

        console.log("Dados da venda para envio:", venda);

        $.ajax({
            method: "POST",
            url: "../controller/controllerVendas.php",
            data: {
                dados: JSON.stringify(venda),
            },
            dataType: "json",
            success: function (response) {
                console.log("Resposta do servidor:", response);
                if (response.ifCreated) {
                    alert("Venda adicionada com sucesso!");
                    window.location.href = "../view/listVendas.php";
                } else if (response.ifUpdated) {
                    alert("Venda atualizada com sucesso!");
                    window.location.href = "../view/listVendas.php";
                } else {
                    alert("Erro ao adicionar/atualizar venda.");
                }
            },
            error: function (xhr, status, error) {
                console.error("Erro AJAX:", status, error);
                alert("Erro ao comunicar com o servidor: " + error);
            },
        });
    });
});