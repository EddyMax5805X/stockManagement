<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style/pattern.css">
    <title>Login Form</title>
    <style>
        header nav ul .a3 a {
            font-weight: 900 !important;
            color: var(--accent) !important;
            text-decoration: underline 2px !important;
        }
    </style>
</head>

<body>
    <?php require_once "../../../patterns/html/loaderPUp.php" ?>
    <?php require_once "../../../patterns/html/overlay.php" ?>
    <main>
        <form method="post">
            <legend>Formulário de Cadastro</legend>

            <div class="input-group">
                <label class="floatingLabel" for="nome" id="labNome">Nome Completo</label>
                <input type="text" name="nome" id="nome" placeholder="Digite o Nome Completo" required>
            </div>

            <div class="input-group">
                <label class="floatingLabel" for="username" id="labUN">Username</label>
                <input type="text" name="username" id="username" placeholder="Digite o Username" required>
            </div>

            <div class="input-group">
                <label class="floatingLabel" for="email" id="labEmail">Email</label>
                <input type="email" name="email" id="email" placeholder="Digite o Email" required>
            </div>

            <div class="input-group">
                <label class="floatingLabel" for="password" id="labPass">Password</label>
                <input type="password" name="password" id="password" placeholder="Digite a Password" required>
            </div>

            <div class="input-group">
                <label class="floatingLabel" for="confirmPassword" id="labConfirmPass">Confirme a Password</label>
                <input type="password" name="confirmPassword" id="confirmPassword" placeholder="Confirme a Password" required>
            </div>

            <span id="msgErro"></span>

            <div class="buttons-group">
                <input type="reset" value="Limpar" class="buttons clean">
                <input type="submit" value="Submeter" class="buttons submit">
            </div>

            <p id="pLink">Já tem uma conta? <a href="loginForm.php" id="link">Faça login!</a></p>
        </form>
    </main>
    <script src="../../../resources/jquery-3.7.1.min.js"></script>
    <script src='\EdnilsonP_EPI_Project\resources\jquery.validate.min.js'></script>
    <script src='\EdnilsonP_EPI_Project\resources\messages_pt_PT.min.js'></script>
    <script src="../js/signup.js"></script>
    <script src="../../../patterns/js/overlay.js"></script>
</body>

</html>