
<header>
    <nav>
        <a id='linkHome' href='#'><i class='fa-solid fa-house'></i></a>
        <ul>
            <li class='a1'><a href='/EdnilsonP_EPI_Project/products/view/listProducts.php '>Produtos</a></li>
            <li class='a2'><a href='\EdnilsonP_EPI_Project\vendas\view\listVendas.php'>Vendas</a></li>
            <li class='a3'><a href='/EdnilsonP_EPI_Project/login/users/view/listUsers.php'>Usuários</a></li>
        </ul>
        <div class='perfil'>
            <p><span><?php echo $_SESSION["nome"] ?> - <span id='perfil'><strong>(<?php echo $_SESSION["perfil"] ?>)</strong></span></br>
                    <?php echo $_SESSION["email_user"] ?></span></br>
             </p>
            <i class='fa-solid fa-circle-user'></i>
        </div>
    </nav>
</header>
<?php require_once "overlay.php" ?>
