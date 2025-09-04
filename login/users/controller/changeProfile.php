<?php 
    require_once "controllerUsers.php";

    $action = alterarPerfil($_GET['id'], $_GET['isPromote']);

    if ($action) {
        header("Location: ../view/viewUser.php?id=" . $_GET["id"]);
    } else {
        echo "<script>alert('Erro ao alterar o perfil do usuário.')</script>";
    }
?>