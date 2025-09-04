$(document).ready(function() {
    const errorMsg = $("#msgErro");
    const btn = $(".submit");
    normalMSG(errorMsg);
    let go = false;

    $("form").validate({
        rules: {
            username: {
                required: true,
            },
            password: {
                required: true,
            }
        },
    });

    btn.on("mouseover", function() {
        if (!$("form").valid()) {
            errorMSG(errorMsg, "Por favor, preencha os campos corretamente.");
            go = false;
        } else {
            normalMSG(errorMsg);
            go = true;
        }
    });
    
    btn.click(function(event) {
        let user = {};
        user['username'] = $("#username").val();
        user['password'] = $("#password").val();
        user['isAuth'] = true;

        console.log(user);
        Notify.showLoader();
        setTimeout(function() {
            if (go == false) {
                Notify.showError("Preencha devidamente os campos!");
                errorMSG(errorMsg, "Preencha devidamente os campos!");
                event.preventDefault();
                return;
            }
            $.ajax({
                url: "../controller/controllerUsers.php",
                method: "POST",
                data: {
                    "dados": JSON.stringify(user)
                },
                complete: function() {
                    console.log("Requisição completa! ");
                },
                success: function(response) {
                    if (response.ifAuth) {
                        window.location.href = "../../../home/dashboard.php"; 
                    } else if (response.wrongPass) {
                        Notify.showError("Senha incorreta! Tente novamente.");
                    } else if (response.notFound) {
                        confirm("Usuário não encontrado no sistema!\nDeseja criar uma conta?") ? (window.location.href = "signupForm.html") : false;
                    } else if (response.inactive) {
                        Notify.showError("Sua conta está inativa! Entre em contacto com o administrador.");
                    } else {
                        Notify.showError("Erro desconhecido! Tente novamente mais tarde.");
                        console.log(response);
                    }
                },
                error: function() {
                    console.error("Erro na requisição!");
                }
            });
        }, 600);

        setTimeout(function() {
            Notify.hideLoader();
        }, 700);
        
        event.preventDefault();
    });
});

function normalMSG(campo) {
    campo.text("Preencha os campos para prosseguir!");
    campo.css("color", "var(--primary)");
}

function errorMSG(campo, erro) {
    campo.text(erro);
    campo.css("color", "var(--danger)");
}

function loading() {
    setTimeout(function() {
        $("#loadingContainer").css("display", "flex");
    }, 0); // Exibe o carregamento após 1 segundo
    

}

