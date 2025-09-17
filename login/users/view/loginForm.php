
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style/pattern.css">
    <title>Login Form</title>
</head>
<body>
    <?php require_once "../../../patterns/html/loaderPUp.php" ?>
    <?php require_once "../../../patterns/html/overlay.php" ?>
    <main>
        <form method="post">
            <legend>Formulário de Login</legend>

            <div class="input-group">
                <label class="floatingLabel" for="username" id="labUN">Username ou Email</label>
                <input type="text" name="username" id="username" placeholder="Digite o Username ou Email" required>
            </div>

            <div class="input-group">
                <label class="floatingLabel" for="password" id="labPass">Password</label>
                <input type="password" name="password" id="password" placeholder="Digite a Password" required>
            </div>

            <span id="msgErro"></span>

            <div class="buttons-group">
                <input type="reset" value="Limpar" class="buttons clean">
                <input type="submit" value="Login" class="buttons submit">
            </div>
            <p id="pLink">Não tem uma conta? <a href="signupForm.php" id="link">Crie uma!</a></p>
        </form>
        <!-- Formulário OTP inicialmente oculto -->
        <div id="otpContainer" style="display:none;">
            <form id="otpForm" method="post">
                <legend>Autenticação em 2 fatores</legend>

                <div class="input-group">
                    <label class="floatingLabel" for="otpCode" id="labOTP">Código OTP</label>
                    <input type="text" name="otpCode" id="otpCode" placeholder="Digite o código de 6 dígitos" maxlength="6" required pattern="\d{6}">
                </div>

                <span id="msgErroOTP"></span>

                <div class="buttons-group">
                    <input type="reset" value="Limpar" class="buttons clean">
                    <input type="submit" value="Verificar" class="buttons submit">
                </div>
                <p id="pLinkOTP">Não recebeu o código? <a href="#" id="resendOTP">Reenviar código</a></p>
            </form>
        </div>
    </main>
    <script src="../../../resources/jquery-3.7.1.min.js"></script>
    <script src='\EdnilsonP_EPI_Project\resources\jquery.validate.min.js'></script>
    <script src='\EdnilsonP_EPI_Project\resources\messages_pt_PT.min.js'></script>
    <script src="../js/login.js"></script>
    <script src="../../../patterns/js/overlay.js"></script>
</body>
</html>