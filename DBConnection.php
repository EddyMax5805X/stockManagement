<?php 
    function connectDB() {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            $host = "localhost";
            $user = "root";
            $pass = "";
            $dbName = "epi_db";
            $port = 3306;

            try {
                $conexao = mysqli_connect($host, $user, $pass, $dbName, $port);

                if ($conexao -> connect_error) {
                    echo "Conexao MySQL Falhou: " . $conexao->connect_error;
                    exit();
                } else {
                    return $conexao;
                }
            } catch (Exception $e) {
                echo $e->getMessage();
            }
    }
?>