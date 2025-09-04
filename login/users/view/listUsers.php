<?php
// Arquivo: login/users/view/listUsers.php

    require_once '../controller/controllerUsers.php';
    require_once '../controller/verifyAccess.php';
    
    if (!hasAccess([1])) {
        echo "<script>
            alert('Acesso restrito ao administrador.')
            window.location.href = '/EdnilsonP_EPI_Project/home/dashboard.php';
        </script>";
        exit();
    }

$users = listUsers();

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Gestão de Usuários</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" 
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" 
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="../../../patterns/css/listPattern.css" />
    <style>
        header nav ul .a3 a {
            font-weight: 900 !important;
            color: var(--accent) !important;
            text-decoration: underline 2px !important;
        }
        .header-search {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 12px;
        }

        main h2 {
            margin: 0;
            font-size: 1.35rem;
            font-weight: 800;
            color: var(--text, #222);
        }

        .search-row {
            position: relative;
            display: flex;
            align-items: center;
        }

        #searchUsers {
            width: 360px;
            max-width: 55vw;
            min-width: 180px;
            padding: 10px 54px 10px 44px;
            font-size: 0.95rem;
            border-radius: 999px;
            border: 1px solid rgba(15, 38, 40, 0.08);
            background: #fff;
            color: var(--text, #222);
            box-shadow: 0 8px 22px rgba(12, 32, 31, 0.04);
            outline: none;
            transition: box-shadow .25s ease, border-color .25s ease, transform .18s ease;
        }

        #searchUsers:focus {
            border-color: var(--primary, #187F76);
            box-shadow: 0 12px 36px rgba(24, 127, 118, 0.08);
            transform: translateY(-1px);
        }

        .search-row .fa-magnifying-glass {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(0, 0, 0, 0.45);
            font-size: 1rem;
            pointer-events: none;
        }

        /* Loader (sobre o input, à direita) */
        #searchLoader {
            display: none;
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.95);
            padding: 6px 10px;
            border-radius: 999px;
            border: 1px solid rgba(15, 38, 40, 0.06);
            box-shadow: 0 8px 20px rgba(15, 38, 40, 0.06);
            z-index: 50;
            font-weight: 700;
            color: var(--primary, #187F76);
            font-size: 0.85rem;
        }

        .spinner {
            width: 14px;
            height: 14px;
            border: 3px solid rgba(24, 127, 118, 0.15);
            border-top-color: var(--primary, #187F76);
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* Filtros no cabeçalho da tabela */
        th .profile-filter,
        th .active-filter {
            display: block;
            margin-top: 8px;
        }

        select#profileFilter {
            min-width: 160px;
            max-width: 220px;
            padding: 8px 12px;
            border-radius: 8px;
            border: 1px solid rgba(15, 38, 40, 0.08);
            background: #fff;
            font-weight: 600;
            color: var(--text, #222);
            box-shadow: 0 6px 18px rgba(12, 32, 31, 0.03);
            cursor: pointer;
            transition: box-shadow .18s ease, border-color .18s ease;
        }

        select#profileFilter:focus {
            outline: none;
            border-color: var(--primary, #187F76);
            box-shadow: 0 10px 28px rgba(24, 127, 118, 0.06);
        }

        select#activeFilter {
            min-width: 120px;
            max-width: 160px;
            padding: 8px 12px;
            border-radius: 8px;
            border: 1px solid rgba(15, 38, 40, 0.08);
            background: #fff;
            font-weight: 600;
            color: var(--text, #222);
            box-shadow: 0 6px 18px rgba(12, 32, 31, 0.03);
            cursor: pointer;
            transition: box-shadow .18s ease, border-color .18s ease;
        }

        select#activeFilter:focus {
            outline: none;
            border-color: var(--primary, #187F76);
            box-shadow: 0 10px 28px rgba(24, 127, 118, 0.06);
        }

        /* Texto "Nada encontrado" */
        .no-results {
            text-align: center;
            color: #666;
            font-weight: 600;
            padding: 18px 0;
        }
    </style>
</head>
<body>
    <?php require_once '../../../patterns/html/header.php'; ?>
    <?php require_once '../../../patterns/html/sidebar.php'; ?>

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
                    <?php
                    if ($users !== false && is_array($users) && count($users) > 0) {
                        foreach ($users as $user) {
                            $thisID = $user->getId();
                            $isActiveText = $user->isActive() ? "Sim" : "Não";
                            $perfilNome = htmlspecialchars($user->getIdPerfil(), ENT_QUOTES, 'UTF-8');
                            echo "<tr>
                                <td>{$thisID}</td>
                                <td>" . htmlspecialchars($user->getNome(), ENT_QUOTES, 'UTF-8') . "</td>
                                <td>" . htmlspecialchars($user->getUsername(), ENT_QUOTES, 'UTF-8') . "</td>
                                <td>" . htmlspecialchars($user->getEmail(), ENT_QUOTES, 'UTF-8') . "</td>
                                <td>{$perfilNome}</td>
                                <td>{$isActiveText}</td>
                                <td><a href='viewUser.php?id={$thisID}'>Detalhes/Ações</a></td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='7' class='no-results'>Nada encontrado</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>

    <?php require_once '../../../patterns/html/footer.php'; ?>

    <script src='../../../resources/jquery-3.7.1.min.js'></script>
    <script src='../../../patterns/js/sidebar.js'></script>

    <script>
        $(document).ready(function () {
            const $searchInput = $('#searchUsers');
            const $profileFilter = $('#profileFilter');
            const $activeFilter = $('#activeFilter');
            const $tableBody = $('#usersTableBody');
            const $loader = $('#searchLoader');
            let ajaxRequest = null;

            function fetchFilteredUsers() {
                const searchTerm = $searchInput.val().trim();
                const profile = $profileFilter.val();
                const active = $activeFilter.val();

                if (ajaxRequest) {
                    ajaxRequest.abort(); // Cancela requisição anterior para evitar sobreposição
                }

                $loader.show();

                ajaxRequest = $.ajax({
                    url: '../controller/controllerUsers.php',
                    method: 'POST',
                    data: {
                        action: 'filterUsers',
                        searchTerm: searchTerm,
                        profile: profile,
                        active: active
                    },
                    dataType: 'json',
                    success: function (response) {
                        $loader.hide();
                        $tableBody.empty();

                        if (response && response.length > 0) {
                            response.forEach(user => {
                                const isActiveText = user.is_active == 1 ? "Sim" : "Não";
                                const perfilNome = user.nome_perfil ? user.nome_perfil : user.id_perfil;
                                const row = `
                                    <tr>
                                        <td>${user.id_user}</td>
                                        <td>${escapeHtml(user.nome_user)}</td>
                                        <td>${escapeHtml(user.username)}</td>
                                        <td>${escapeHtml(user.email_user)}</td>
                                        <td>${escapeHtml(perfilNome)}</td>
                                        <td>${isActiveText}</td>
                                        <td><a href="viewUser.php?id=${user.id_user}">Detalhes/Ações</a></td>
                                    </tr>
                                `;
                                $tableBody.append(row);
                            });
                        } else {
                            $tableBody.append('<tr><td colspan="7" class="no-results">Nada encontrado</td></tr>');
                        }
                    },
                    error: function () {
                        $loader.hide();
                        $tableBody.html('<tr><td colspan="7" class="no-results">Erro ao buscar usuários</td></tr>');
                    }
                });
            }

            // Função para escapar texto e evitar XSS
            function escapeHtml(text) {
                return $('<div>').text(text).html();
            }

            // Eventos para atualização instantânea ao digitar ou mudar filtro
            $searchInput.on('input', debounce(fetchFilteredUsers, 300));
            $profileFilter.on('change', fetchFilteredUsers);
            $activeFilter.on('change', fetchFilteredUsers);

            // Função debounce para melhorar performance
            function debounce(func, wait) {
                let timeout;
                return function () {
                    const context = this, args = arguments;
                    clearTimeout(timeout);
                    timeout = setTimeout(() => func.apply(context, args), wait);
                };
            }
        });
    </script>
</body>
</html>