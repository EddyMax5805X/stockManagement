<?php
    require_once "/xampp/htdocs/EdnilsonP_EPI_Project/login/users/controller/verifyAccess.php";
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Dashboard - E.P.S. Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="../patterns/css/listPattern.css" />
    <link rel="stylesheet" href="../patterns/css/dashboard.css" />
</head>

<body>
    <?php require_once "../patterns/html/header.php"; ?>
    <?php require_once "../patterns/html/sidebar.php"; ?>

    <main>
        <h2>Dashboard</h2>
        <p>Bem-vindo, <?php echo $_SESSION["nome"] ?>!</p>
        <section class="overview-cards" aria-label="Resumo rápido">
            <div class="card" role="region" aria-label="Total de produtos">
                <p>ID de Produtos: <span>150</span></p>
            </div>
            <div class="card" role="region" aria-label="Vendas realizadas hoje">
                <p>Vendas Hoje: <span>35</span></p>
            </div>
            <div class="card" role="region" aria-label="Receita do mês">
                <p>Receita do Mês: <span>MZN 12.450,00</span></p>
            </div>
        </section>

        <section class="recent-activities" aria-labelledby="atividades-recentes-title">
            <h3 id="atividades-recentes-title">Atividades Recentes</h3>
            <ul>
                <li>Venda realizada - Produto 1 - MZN 1500,00</li>
                <li>Atualização de stock - Produto ABC +20 unidades</li>
                <li>Relatório mensal gerado</li>
            </ul>
        </section>

    </main>

    <?php require_once "../patterns/html/footer.php"; ?>
    <script src="../patterns/js/sidebar.js"></script>
    <script src="../resources/jquery-3.7.1.min.js"></script>
</body>

</html>