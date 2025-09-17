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

    

    // Inicialmente o OTP está oculto, só mostramos após login inicial OK
    // No seu código AJAX de login, quando receber sucesso para mostrar OTP, chame showOTPForm()

    // Exemplo de uso (adaptar no AJAX de login):
    /*
    if (response.requireOTP) {
        showOTPForm();
    }
    */

    // Validação simples do OTP form
    $("#otpForm").on("submit", function(event) {
        event.preventDefault();

        let otpCode = $("#otpCode").val().trim();
        if (!/^\d{6}$/.test(otpCode)) {
            errorMSG($("#msgErroOTP"), "Por favor, insira um código válido de 6 dígitos.");
            return;
        }

        // Aqui você pode fazer AJAX para validar o OTP no backend
        // Exemplo:
        /*
        $.post("controller/controllerUsers.php", { action: "verifyOTP", code: otpCode }, function(response) {
            if (response.valid) {
                window.location.href = "../../../home/dashboard.php";
            } else {
                errorMSG($("#msgErroOTP"), "Código OTP inválido ou expirado.");
            }
        }, "json");
        */
    });

    // Reenvio do código OTP
    $("#resendOTP").on("click", function(event) {
        event.preventDefault();
        // Aqui você pode fazer AJAX para reenviar o código OTP
        // Exemplo:
        /*
        $.post("controller/controllerUsers.php", { action: "resendOTP" }, function(response) {
            if (response.sent) {
                Notify.showSuccess("Código OTP reenviado para seu email.");
            } else {
                Notify.showError("Erro ao reenviar o código OTP.");
            }
        }, "json");
        */
    });
});

function showOTPForm() {
        $("form").hide(); // Esconde o formulário de login
        $("#otpContainer").fadeIn(400); // Mostra o formulário OTP com fade
        normalMSG($("#msgErroOTP")); // Mensagem padrão no campo OTP
    }

    // Função para esconder o formulário OTP e mostrar o login (caso necessário)
    function showLoginForm() {
        $("#otpContainer").hide();
        $("form").show();
    }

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

