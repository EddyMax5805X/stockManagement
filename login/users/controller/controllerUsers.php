<?php 
    require_once "/xampp/htdocs/EdnilsonP_EPI_Project/login/users/model/sessao.php";
    require_once "/xampp/htdocs/EdnilsonP_EPI_Project/login/users/model/user.php";
    session_start();
$conexao = connectDB();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST["action"]) && $_POST["action"] === "filterUsers") {
        // Processa filtro AJAX de usuários
        $searchTerm = $_POST['searchTerm'] ?? '';
        $profile = $_POST['profile'] ?? '';
        $active = $_POST['active'] ?? '';

        $filteredUsers = filterUsers($searchTerm, $profile, $active);

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($filteredUsers);
        exit;
    } elseif (isset($_POST["dados"])) {
        // Processa login ou cadastro (JSON no campo dados)
        $credenciais = json_decode($_POST["dados"]);
        if ($credenciais->isAuth) {
            $resposta = login($credenciais->username, $credenciais->password);
        } else {
            $user = new User(null, $credenciais->nome, $credenciais->username, $credenciais->email, $credenciais->password, null, null);
            $createdUser = cadastroUser($user);
            $resposta = new stdClass();
            $resposta->ifCreated = $createdUser;
        }
        header("Content-type: application/json");
        echo json_encode($resposta);
        exit;
    }
}

    function cadastroUser($user) {
        global $conexao;
        $resAutenticacao = new stdClass();
        try {
            $sql = "INSERT INTO user VALUES (DEFAULT, '{$user->getNome()}', '{$user->getUsername()}', '{$user->getEmail()}', '{$user->getPassword()}', 2, 0)";
            return $ps = mysqli_query($conexao, $sql);
        } catch (Exception $e) {
            echo "ERROR: " . $e->getMessage();
        }
    }

    function login($username, $password) {
        global $conexao;
        $resAutenticacao = new stdClass();
        $resAutenticacao->ifAuth = false;
        $resAutenticacao->inactive = false;
        $resAutenticacao->wrongPass = false;
        $resAutenticacao->notFound = false;

        $sql = "SELECT * FROM user WHERE 
            username = '$username' 
            OR 
            email_user = '$username'";
        $result = mysqli_query($conexao, $sql);
        $rs = mysqli_fetch_assoc($result);

        if (mysqli_num_rows($result) > 0) {
            if (password_verify($password, $rs['password'])) {
                if ($rs["is_active"] == 1) {
                    $sessao = new sessao();
                    $token = uniqid("_ssid", true);
                    $ifValid = true;
                    $userID = $rs['id_user'];

                    $createdSession = $sessao->registarSessao($token, $ifValid, $userID);

                    if ($createdSession == 1 || $createdSession === true) {
                        setcookie("epsSSID", $token, time() + (86400 * 30), "/");
                        $resAutenticacao->ifAuth = true;
                    }
                } else {
                    $resAutenticacao->inactive = true;
                }
            } else {
                $resAutenticacao->wrongPass = true;
            }
        } else {
            $resAutenticacao->notFound = true;
        }
        return $resAutenticacao;
    }

    function listUsers() {
        global $conexao;
        $sql = "SELECT u.id_user, u.nome_user, u.username, u.email_user, p.nome, u.is_active 
                FROM user u
                JOIN perfil p
                ON u.id_perfil = p.id";
        $users = array();
        $ps = mysqli_query($conexao, $sql);

        if ($ps) {
            while ($rs = mysqli_fetch_assoc($ps)) {
                $user = new User($rs['id_user'], $rs['nome_user'], $rs['username'], $rs['email_user'], null,  $rs['is_active'], $rs['nome']);
                array_push($users, $user);
            }
            return $users;
        } else {
            return false;
        }
    }

    function logout() {
        global $conexao;
        $token = $_COOKIE["epsSSID"];
        $sql = "UPDATE sessao SET is_valid = 0 WHERE token = '$token'";
        return mysqli_query($conexao, $sql);
        
    }
    function filterUsers($searchTerm, $profile, $active) {
    global $conexao;

    $conditions = [];
    $params = [];
    $types = "";

    if (!empty($searchTerm)) {
        $searchTerm = "%".mysqli_real_escape_string($conexao, $searchTerm)."%";
        $conditions[] = "(u.nome_user LIKE ? OR u.username LIKE ? OR u.email_user LIKE ?)";
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $types .= "sss";
    }

    if (!empty($profile)) {
        $profile = mysqli_real_escape_string($conexao, $profile);
        $conditions[] = "p.nome = ?";
        $params[] = $profile;
        $types .= "s";
    }

    if ($active !== '' && ($active === '0' || $active === '1')) {
        $active = (int)$active;
        $conditions[] = "u.is_active = ?";
        $params[] = $active;
        $types .= "i";
    }

    $whereClause = "";
    if (count($conditions) > 0) {
        $whereClause = "WHERE " . implode(" AND ", $conditions);
    }

    $sql = "SELECT u.id_user, u.nome_user, u.username, u.email_user, p.nome AS nome_perfil, u.is_active, u.id_perfil 
            FROM user u 
            JOIN perfil p ON u.id_perfil = p.id 
            $whereClause 
            ORDER BY u.nome_user ASC";

    $stmt = $conexao->prepare($sql);
    if ($stmt === false) {
        // Retorna falso ou array vazio em caso de erro na preparação
        return false;
    }

    if (count($params) > 0) {
        $stmt->bind_param($types, ...$params);
    }

    $stmt->execute();

    $result = $stmt->get_result();
    $users = [];

    while ($row = $result->fetch_assoc()) {
        $users[] = (object)$row;
    }

    $stmt->close();

    return $users;
}
    function procurarUser($id) {
        global $conexao;
        $sql = "SELECT * FROM user WHERE id_user=$id";
        $ps = mysqli_query($conexao, $sql);
        $rs = mysqli_fetch_assoc($ps);
        $user = new User($rs['id_user'], $rs['nome_user'], $rs['username'], $rs['email_user'], $rs['password'], $rs['is_active'], $rs['id_perfil']);
        return $user;
    }
/*
    function procuraUserNome($nome) {
        global $conexao;
        $sql = "SELECT * FROM user WHERE nome_user LIKE '%$nome%'";
        $users = array();
        $ps = mysqli_query($conexao, $sql);

        if ($ps) {
            while ($rs = mysqli_fetch_assoc($ps)) {
                $user = new User($rs['id_user'], $rs['nome_user'], $rs['username'], $rs['email_user'], null,  $rs['is_active'], null);
                array_push($users, $user);
            }
            return $users;
        } else {
            return false;
        }
    }

    function filtraUserActive($isActive) {
        global $conexao;
        $sql = "SELECT u.id_user, u.nome_user, u.username, u.email_user, p.nome, u.is_active 
                FROM user u
                JOIN perfil p
                ON u.id_perfil = p.id
                WHERE u.is_active = $isActive";
        $users = array();
        $ps = mysqli_query($conexao, $sql);

        if ($ps) {
            while ($rs = mysqli_fetch_assoc($ps)) {
                $user = new User($rs['id_user'], $rs['nome_user'], $rs['username'], $rs['email_user'], null,  $rs['is_active'], $rs['nome']);
                array_push($users, $user);
            }
            return $users;
        } else {
            return false;
        }
    }

    function filtraUserPerfil($perfil) {
        global $conexao;
        $sql = "SELECT u.id_user, u.nome_user, u.username, u.email_user, p.nome, u.is_active 
                FROM user u
                JOIN perfil p
                ON u.id_perfil = p.id
                WHERE p.nome = '$perfil'";
        $users = array();
        $ps = mysqli_query($conexao, $sql);

        if ($ps) {
            while ($rs = mysqli_fetch_assoc($ps)) {
                $user = new User($rs['id_user'], $rs['nome_user'], $rs['username'], $rs['email_user'], null,  $rs['is_active'], $rs['nome']);
                array_push($users, $user);
            }
            return $users;
        } else {
            return false;
        }
    }
*/
    function estadoUser($user, $isActive) {
        global $conexao;
        if ($isActive == "true" || $isActive == 1) {
            $sql = "UPDATE user SET is_active = 0 WHERE id_user=$user";
        } else {
            $sql = "UPDATE user SET is_active = 1 WHERE id_user=$user";
        }
        return mysqli_query($conexao, $sql);
    }

    function alterarPerfil($id, $isPromote) {
        global $conexao;
        if ($isPromote == true) {
            $sql = "UPDATE user SET id_perfil = 1 WHERE id_user={$id}";
        } else {
            $sql = "UPDATE user SET id_perfil = 2 WHERE id_user={$id}";
        }
        return mysqli_query($conexao, $sql);
    }

    function verifyAutenticacao() {
        //print_r($_SESSION["uID"]);
        $ifAuth = false;

        if (isset($_COOKIE["epsSSID"])) {
            $session = new sessao();
            $token = $_COOKIE["epsSSID"];
            $selectedSession = $session->selecionarSessao($token, true);

            if ($selectedSession != null) {
                $_SESSION["nome"] = $selectedSession['nome_user'];
                $_SESSION["email_user"] = $selectedSession['email_user'];
                $_SESSION["perfil"] = $selectedSession['nome'];
                $ifAuth = true;
            }
        }
        return $ifAuth;
    }

    function gerarToken() {
        return uniqid("_T", true);
    }
?>