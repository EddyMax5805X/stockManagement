jQuery(document).ready(function() {

    jQuery(".submit").click(function(event) {
        let product = {};
        product.id = jQuery("#id").val();
        product.nome = jQuery("#nome").val();
        product.categoria = jQuery("#categoria").val();
        product.precoCusto = jQuery("#precoCusto").val();
        product.precoVenda = jQuery("#precoVenda").val();
        product.unidadeMedida = jQuery("#unidadeMedida").val();
        product.stockAtual = jQuery("#stockAtual").val();
        product.stockMinimo = jQuery("#stockMinimo").val();
        product.isActive = jQuery("#trueActive").is(":checked");
        product.descricao = jQuery("#descricao").val();
        product.isUpdate = jQuery("#isUpdate").is(":checked");

        console.log("Product object created: ", product);

        if (
            product.nome !== "" &&
            product.categoria !== "" &&
            product.precoCusto !== "" &&
            product.precoVenda !== "" &&
            product.unidadeMedida !== "" &&
            product.stockAtual !== ""
        ) {
            if (
            !isNaN(product.precoCusto) &&
            !isNaN(product.precoVenda) &&
            !isNaN(product.stockMinimo) &&
            !isNaN(product.stockAtual)
            ) {
                console.log("Product data is valid");
                jQuery.ajax({
                    method: "POST",
                    url: "../controller/controllerProducts.php",
                    data: {
                        "dados": JSON.stringify(product)
                    },
                    success: function(response) {
                        console.log("Response from server: ", response);
                        if (response.ifCreated) {
                            console.log("Produto adicionado com sucesso!");
                            alert("Produto adicionado com sucesso!");
                            window.location.href = "../view/listProducts.php";
                        } else if (response.ifUpdated) {
                            console.log("Produto atualizado com sucesso!");
                            alert("Produto atualizado com sucesso!");
                            window.location.href = "../view/listProducts.php";
                        } else {
                            console.log("Erro ao adicionar/atualizar produto: ", response);
                            alert("Erro ao adicionar/atualizar produto: " + response);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("AJAX request failed: ", status, error);
                        alert("Erro ao comunicar com o servidor: " + error);
                    }
                });
            } else {
                console.log("Os campos de preço e stock devem ser numéricos.");
            }
        } else {
            console.log("Preencha todos os campos obrigatórios.");
        }

        event.preventDefault();
    });
});