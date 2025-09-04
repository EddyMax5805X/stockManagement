<?php
require_once "../controller/controllerProducts.php";
require_once "../../DBConnection.php";
require_once "../../login/users/controller/verifyAccess.php";

$products = listProducts();

$con = connectDB();
$categories = [];
if ($con) {
    $sqlCats = "SELECT DISTINCT categoria FROM produto WHERE categoria IS NOT NULL AND categoria <> '' ORDER BY categoria ASC";
    $resCats = mysqli_query($con, $sqlCats);
    if ($resCats) {
        while ($r = mysqli_fetch_assoc($resCats)) {
            $categories[] = $r['categoria'];
        }
        mysqli_free_result($resCats);
    }
}
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="../../patterns/css/listPattern.css">
    <title>Gestão de Produtos</title>

    <style>
        header nav ul .a1 a {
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

        #searchProducts {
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

        #searchProducts:focus {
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

        /* Select de categoria (no th) */
        th .category-filter {
            display: block;
            margin-top: 8px;
        }

        select#categoryFilter {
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

        select#categoryFilter:focus {
            outline: none;
            border-color: var(--primary, #187F76);
            box-shadow: 0 10px 28px rgba(24, 127, 118, 0.06);
        }

        /* Select de ativo (no th) */
        th .active-filter {
            display: block;
            margin-top: 8px;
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

        /* Responsividade */
        @media (max-width: 880px) {
            .header-search {
                flex-direction: column;
                align-items: stretch;
                gap: 10px;
            }

            #searchProducts {
                width: 100%;
                max-width: 100%;
                padding-right: 64px;
            }

            th .category-filter {
                margin-top: 6px;
            }

            th .active-filter {
                margin-top: 6px;
            }
        }
    </style>
</head>

<body>
    <?php require_once "../../patterns/html/header.php"; ?>
    <?php require_once "../../patterns/html/sidebar.php"; ?>

    <main>
        <div class="header-search" role="search">
            <a href="addProduct.php"><button class="buttons submit"><i class="fa-solid fa-plus"></i> Cadastrar produto</button></a>
            <h2>Gestão de Stock</h2>

            <div class="search-row" aria-hidden="false">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                <input
                    type="search"
                    name="searchProducts"
                    id="searchProducts"
                    placeholder="Pesquisar Produtos..."
                />
                <div id="searchLoader" aria-hidden="true">
                    <div class="spinner" aria-hidden="true"></div>
                    <div>Pesquisando...</div>
                </div>
            </div>
        </div>

        <div class="table-wrapper">
            <table border="1" aria-describedby="table-caption">
                <caption id="table-caption" style="display:none">Lista de produtos</caption>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>
                            Categoria
                            <span class="category-filter">
                                <select id="categoryFilter" aria-label="Filtrar por categoria">
                                    <option value="">Todas</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?php echo $cat; ?>">
                                            <?php echo $cat; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </span>
                        </th>
                        <th>Preço Compra</th>
                        <th>Preço Venda</th>
                        <th>Un. Medida</th>
                        <th>Stock Atual</th>
                        <th>
                            Ativo?
                            <span class="active-filter">
                                <select id="activeFilter" aria-label="Filtrar por estado ativo">
                                    <option value="">Todos</option>
                                    <option value="1">Ativos</option>
                                    <option value="0">Inativos</option>
                                </select>
                            </span>
                        </th>
                        <th>Operações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($products !== false && is_array($products) && count($products) > 0) {
                        foreach ($products as $product) {
                            $thisID = $product->getId();
                            $isActiveText = $product->getIsActive() ? "Sim" : "Não";

                            echo "<tr>
                                <td>" . $thisID. "</td>
                                <td>" . $product->getNome() . "</td>
                                <td>" . $product->getCategoria() . "</td>
                                <td>MZN " . number_format($product->getPrecoCusto(), 2, ',', '.') . "</td>
                                <td>MZN " . number_format($product->getPrecoVenda(), 2, ',', '.') . "</td>
                                <td>" . $product->getUnidadeMedida() . "</td>
                                <td>" . $product->getStockAtual() . "</td>
                                <td>{$isActiveText}</td>
                                <td><a href='viewProduct.php?id=" . $thisID . "'>Detalhes/Ações</a></td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='9' class='no-results'>Nada encontrado</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>

    <?php require_once "../../patterns/html/footer.php"; ?>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="../../patterns/js/sidebar.js"></script>

    <script>
        $(function() {
            function debounce(fn, wait) {
                var t;
                return function() {
                    var args = arguments;
                    var ctx = this;
                    clearTimeout(t);
                    t = setTimeout(function() {
                        fn.apply(ctx, args);
                    }, wait);
                };
            }

            $(function() {
                var $input = $('#searchProducts');
                var $category = $('#categoryFilter');
                var $active = $('#activeFilter');
                var $tbody = $('table tbody');
                var $loader = $('#searchLoader');

                function renderNoResults(message) {
                    $tbody.html('<tr><td colspan="9" class="no-results">' + message + '</td></tr>');
                }

                function doSearch() {
                    var q = $input.val().trim();
                    var category = $category.val().trim();
                    var active = $active.val().trim(); // '' | '1' | '0'

                    $loader.show();

                    $.ajax({
                        url: '../controller/searchProductsAjax.php',
                        method: 'GET',
                        data: {
                            q: q,
                            category: category,
                            active: active
                        },
                        dataType: 'json',
                        timeout: 10000
                    }).done(function(data) {
                        $tbody.empty();
                        if (Array.isArray(data) && data.length) {
                            data.forEach(function(p) {
                                var isActive = p.isActive ? 'Sim' : 'Não';
                                var precoCusto = (p.precoCusto !== null && !isNaN(p.precoCusto)) ? Number(p.precoCusto).toLocaleString('pt-PT', {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2
                                }) : '0,00';
                                var precoVenda = (p.precoVenda !== null && !isNaN(p.precoVenda)) ? Number(p.precoVenda).toLocaleString('pt-PT', {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2
                                }) : '0,00';

                                var row = '<tr>' +
                                    '<td>' + p.id + '</td>' +
                                    '<td>' + p.nome + '</td>' +
                                    '<td>' + p.categoria + '</td>' +
                                    '<td>MZN ' + precoCusto + '</td>' +
                                    '<td>MZN ' + precoVenda + '</td>' +
                                    '<td>' + p.unidadeMedida + '</td>' +
                                    '<td>' + p.stockAtual + '</td>' +
                                    '<td>' + isActive + '</td>' +
                                    '<td><a href="viewProduct.php?id=' + p.id + '">Detalhes/Ações</a></td>' +
                                    '</tr>';
                                $tbody.append(row);
                            });
                        } else {
                            renderNoResults('Nada encontrado');
                        }
                    }).fail(function() {
                        renderNoResults('Erro na pesquisa. Tente novamente.');
                    }).always(function() {
                        $loader.hide();
                    });
                }

                var debounced = debounce(doSearch, 300);

                $input.on('input', debounced);
                $input.on('keydown', function(e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        doSearch();
                    }
                });
                $input.on('search', debounced);

                $category.on('change', function() {
                    doSearch();
                });
                $active.on('change', function() {
                    doSearch();
                });
            });
        });
    </script>
</body>

</html>