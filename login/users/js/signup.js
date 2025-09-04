$(document).ready(function () {
    const errorMsg = $('#msgErro');
    const submitBtn = $('.submit');
    let go = false;
    const password = $('#password');
    const confirmPass = $('#confirmPassword');
    normalMSG(errorMsg);
    $.validator.addMethod("strongPass", function (value) {
        return /^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-]).{8,}$/.test(value);
    }, "A password deve conter pelo menos 1 letra maiúscula, 1 minúscula, 1 número e 1 caractere especial.");
    $("form").validate({
        rules: {
            nome: {
                required: true,
                minlength: 3,
            },
            username: {
                required: true,
                minlength: 3
            },
            email: {
                required: true,
                email: true
            },
            password: {
                required: true,
                minlength: 8,
                strongPass: true
            },
            confirmPassword: {
                required: true,
                equalTo: "#password"
            }
        },
        messages: {
            nome: {
                required: "Por favor, insira o seu nome completo.",
                minlength: "O nome deve ter pelo menos 3 caracteres.",
            },
            username: {
                required: "Por favor, insira o seu username.",
                minlength: "O username deve ter pelo menos 3 caracteres."
            },
            email: {
                required: "Por favor, insira o seu email.",
                email: "Por favor, insira um email válido."
            },
            password: {
                required: "Por favor, insira a sua password.",
                minlength: "A password deve ter pelo menos 8 caracteres.",

            },
            confirmPassword: {
                required: "Por favor, confirme a sua password.",
                equalTo: "As passwords não coincidem."
            }
        },
    });
    submitBtn.on("mouseover", function () {
        if (!$("form").valid()) {
            errorMSG(errorMsg, "Por favor, preencha todos os campos corretamente.");
            go = false;
        } else {
            normalMSG(errorMsg);
            go = true;
        }
    });

    submitBtn.click(function (event) {
        let user = {};
        user['nome'] = $('#nome').val();
        user['username'] = $('#username').val();
        user['email'] = $('#email').val();
        user['password'] = password.val();
        user['isAuth'] = false;
        console.log(user);

        Notify.showLoader();
        setTimeout(function () {

            if (user['nome'] == "" || user['username'] == "" || user['email'] == "" || password.val() == "" || confirmPass.val() == "") {
                Notify.showError("Preencha devidamente os campos!");
                errorMSG(errorMsg);
                event.preventDefault();
            } else if (go == false) {
                Notify.showError("Preencha os campos corretamente para prosseguir!");
                errorMSG(errorMsg, "Por favor, preencha todos os campos corretamente.");
                event.preventDefault();
            } else {
                $.ajax({
                    url: "../controller/controllerUsers.php",
                    method: "POST",
                    data: {
                        "dados": JSON.stringify(user)
                    },
                    complete: function () {
                        console.log("Requisição completa!");
                    },
                    success: function (response) {
                        console.log(response);
                        if (response.ifCreated) {
                            Notify.showSuccess("Cadastro realizado com sucesso!\nEntretanto, aguarde a ativação da sua conta pelo administrador.", {
                                autoHide: true,
                                timeout: 10000
                            });
                            setTimeout(function () {
                                window.location.href = "../view/loginForm.php";
                            }, 10000);

                        } else {
                            Notify.showError("Erro ao cadastrar usuário! Tente novamente mais tarde.\n" + response);
                        }
                    },
                    error: function () {
                        console.error("Erro na requisição!");
                    }
                });
                event.preventDefault();
            }
        }, 500);

        setTimeout(function () {
            Notify.hideLoader();
        }, 600);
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