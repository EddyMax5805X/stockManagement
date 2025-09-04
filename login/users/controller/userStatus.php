<?php 
    require_once "controllerUsers.php";

    $status = estadoUser($_GET["id"], $_GET["isActive"]);
    if ($status) {
        header("Location: ../view/viewUser.php?id=" . $_GET["id"]);
    } else {
        echo "<script>alert('Erro ao alterar o estado do usuário.')</script>";
    }
?>