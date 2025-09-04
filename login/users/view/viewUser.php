<?php 
    require_once '../controller/controllerUsers.php';
    require_once '..\controller\verifyAccess.php';
    
    if (!hasAccess([1])) {
        echo "<script>
            alert('Acesso restrito ao administrador.')
            window.location.href = '/EdnilsonP_EPI_Project/home/dashboard.php';
        </script>";
        exit();
    }

    $user = procurarUser($_GET['id']);
    $id = $user->getID();
    $perfil = ($user->getIdPerfil() == 1) ? "Administrador" : "Vendedor";

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="../../../patterns/css/visualizePattern.css">
    <title>Ver Usuário</title>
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
    <?php require_once "../../../patterns/html/header.php" ?>
    <?php require_once "../../../patterns/html/sidebar.php" ?>
    <main>
        <h2>Visualizar Usuário</h2>
        <div class="divs">
            <div class="left">
                <p>ID do Usuário: &nbsp; <span class="heavy"><?php echo $id ?></span></p> <hr>
                <p>Nome do Usuário: &nbsp; <span class="heavy"><?php echo $user->getNome() ?></span></p> <hr>
                <p>Username: &nbsp; <span class="heavy"><?php echo $user->getUsername() ?></span></p> <hr>
                <p>Email: &nbsp; <span class="heavy"><?php echo $user->getEmail() ?></span></p> <hr>
                <p>Perfil: &nbsp; <span id="profile" class="heavy"><?php echo $perfil ?></span></p> <hr>
                <p>Está Activo? &nbsp; <span id="active" class="heavy"><?php echo ($user->isActive() == 1) ? "Sim" : "Não" ?></span></p> <hr>
                
            </div>
        </div>
        <div class="buttons">
            <a href="listUsers.php"><button class="clean"><i class="fa-solid fa-arrow-left"></i> Voltar</button></a>
            <a href="../controller/userStatus.php?id=<?php echo $id. "&" ."isActive=true" ?>" id="togOff"><button class="toggle-off"><i class="fa-solid fa-toggle-off"></i> Desativar Usuário</button></a>
            <a href="../controller/userStatus.php?id=<?php echo $id. "&" ."isActive=false" ?>" id="togOn"><button class="toggle-on"><i class="fa-solid fa-toggle-on"></i> Ativar Usuário</button></a>
            <?php $isPromote = ($perfil == "Administrador") ? false : true; echo "<a href='../controller/changeProfile.php?id=$id&isPromote=$isPromote'><button class='submit'><i class='fa-solid fa-pen-to-square'></i>Alterar Perfil</button></a>" ?>
        </div>
    </main>
    <?php require_once "../../../patterns/html/footer.php" ?>
    <script src="../../../resources/jquery-3.7.1.min.js"></script>
    <script src="../js/viewUser.js"></script>
    <script src="../../../patterns/js/sidebar.js"></script>
</body>
</html>