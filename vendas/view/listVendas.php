<?php 
    require_once '\xampp\htdocs\EdnilsonP_EPI_Project\login\users\controller\verifyAccess.php';
    require_once '../controller/controllerVendas.php';
    
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendas</title>
    <link rel="stylesheet" href="\EdnilsonP_EPI_Project\patterns/css/theme.css">
    <link rel="stylesheet" href="\EdnilsonP_EPI_Project\patterns/css/listPattern.css">
</head>
<body>
    <?php require_once '/xampp/htdocs/EdnilsonP_EPI_Project/patterns/html/header.php'; ?>
    <?php require_once '/xampp/htdocs/EdnilsonP_EPI_Project/patterns/html/sidebar.php'; ?>

    <main>
        <div class="header-search" role="search">
            <h2>Gestão de Usuários</h2>

            <div class="search-row" aria-hidden="false">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                <input
                    type="search"
                    name="searchUsers"
                    id="searchUsers"
                    placeholder="Pesquisar Usuários..."
                    aria-label="Pesquisar Usuários"
                    autocomplete="off"
                />
                <div id="searchLoader" aria-hidden="true">
                    <div class="spinner" aria-hidden="true"></div>
                    <div>Pesquisando...</div>
                </div>
            </div>
        </div>

        <div class="table-wrapper" role="region" aria-live="polite" aria-relevant="all" aria-atomic="true">
            <table border="1" aria-describedby="table-caption" role="table" width="100%" cellspacing="0">
                <caption id="table-caption" class="sr-only">Lista de Usuários com filtros de pesquisa</caption>
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Nome</th>
                        <th scope="col">Username</th>
                        <th scope="col">Email</th>
                        <th scope="col">
                            Perfil
                            <span class="profile-filter">
                                <select id="profileFilter" aria-label="Filtrar por perfil">
                                    <option value="" selected>Todos</option>
                                    <option value="Administrador">Administrador</option>
                                    <option value="Vendedor">Vendedor</option>
                                </select>
                            </span>
                        </th>
                        <th scope="col">
                            Ativo?
                            <span class="active-filter">
                                <select id="activeFilter" aria-label="Filtrar por estado ativo">
                                    <option value="" selected>Todos</option>
                                    <option value="1">Ativos</option>
                                    <option value="0">Inativos</option>
                                </select>
                            </span>
                        </th>
                        <th scope="col">Operações</th>
                    </tr>
                </thead>
                <tbody id="usersTableBody">
                    
                </tbody>
            </table>
        </div>
    </main>
    <?php require_once '/xampp/htdocs/EdnilsonP_EPI_Project/patterns/html/footer.php'; ?>
</body>
</html>