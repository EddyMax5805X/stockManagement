<?php 
    require_once "/xampp/htdocs/EdnilsonP_EPI_Project/DBConnection.php";
    $conexao = connectDB();
    class sessao {

        public function registarSessao($token, $ifValid, $userID) {
            global $conexao;
            try {
                $sql = "INSERT INTO sessao VALUES (DEFAULT, $userID, '$token', $ifValid, DEFAULT)";
                $ps = mysqli_query($conexao, $sql);
                if ($ps) {
                    return true; 
                } else {
                    return false;
                } 
            } catch (Exception $e) {
                echo "ERROR: " . $e->getMessage();
            }
            
        }

        public function selecionarSessao($token, $ifValid) {
            global $conexao;
            $sql = "SELECT s.token, s.is_valid, u.nome_user, u.email_user, p.nome FROM sessao s JOIN user u ON s.id_user = u.id_user JOIN perfil p ON u.id_perfil = p.id WHERE s.is_valid = $ifValid AND s.token='$token'";
            $ps = mysqli_query($conexao, $sql);
            return mysqli_fetch_assoc($ps);
        }
    }
?>