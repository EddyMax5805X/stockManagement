<?php 
    require_once "controllerUsers.php";
    session_start();
    if (isset($_COOKIE["epsSSID"])) {
        logout();
        setcookie("epsSSID", "", time() - 3600, "/");
    }
    session_destroy();
    header("Location: ../view/loginForm.php");
?>