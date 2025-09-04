<?php
require_once '\xampp\htdocs\EdnilsonP_EPI_Project\DBConnection.php';
if (!isset($_SESSION)) {
    session_start();
}

// Verifica se o usuário está logado (sessão válida)
function isLoggedIn(): bool
{
    $conexao = connectDB();
    if (!isset($_COOKIE['epsSSID'])) {
        return false;
    }
    $token = $_COOKIE['epsSSID'];
    $stmt = $conexao->prepare("SELECT s.token, s.is_valid, u.nome_user, u.email_user, u.is_active, u.id_perfil, p.nome 
                                FROM sessao s 
                                JOIN user u ON s.id_user = u.id_user 
                                JOIN perfil p ON u.id_perfil = p.id 
                                WHERE s.is_valid = 1 AND s.token=?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 0) {
        return false;
    }
    $row = $result->fetch_assoc();
    if ((int)$row['is_active'] !== 1) {
        return false;
    }
    // Preenche sessão
    $_SESSION['token'] = $token;
    $_SESSION['nome'] = $row['nome_user'];
    $_SESSION['email_user'] = $row['email_user'];
    $_SESSION['perfil'] = $row['nome'];
    $_SESSION['id_perfil'] = $row['id_perfil'];
    return true;
}

// Verifica se o usuário tem acesso ao perfil permitido
function hasAccess(array $allowedRoles): bool
{
    if (!isLoggedIn()) {
        return false;
    }
    // id_perfil já está na sessão
    if (!isset($_SESSION['id_perfil'])) {
        return false;
    }
    return in_array((int)$_SESSION['id_perfil'], $allowedRoles, true);
}

if (!isLoggedIn()) {
    echo "<script>
        alert('Faça login para continuar.')
        window.location.href = '/EdnilsonP_EPI_Project/login/users/view/loginForm.php';
    </script>";
    exit();
}

// Para páginas restritas ao admin (ex: cadastro/edição de produtos):
// $allowedRoles = [1]; // 1 = Admin
// if (!hasAccess($allowedRoles)) {
//     echo "<script>
//         alert('Acesso restrito ao administrador.')
//         window.location.href = '/EdnilsonP_EPI_Project/home/dashboard.php';
//     </script>";
//     exit();
// }

// Se chegou aqui, usuário tem acesso permitido. O código da página continua...
