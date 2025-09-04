<?php 
    require_once "controllerProducts.php";

    $status = productStatus($_GET["id"], $_GET["isActive"]);
    if ($status) {
        header("Location: ../view/viewProduct.php?id=" . $_GET["id"]);
    } else {
        echo "<script>alert('Erro ao alterar o estado do produto.')</script>";
    }
?>