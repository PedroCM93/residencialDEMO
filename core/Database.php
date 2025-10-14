<?php
class Database{
    public static function connection(): PDO {
        /*$host = "localhost";
        $database = "ControlCondominiosTorre1";
        $user = "sa";
        $password = "SQL1232025";
        $dsn = "sqlsrv:Server=$host;Database=$database";
        $pdo = new PDO($dsn, $user, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
        */
        /*$host = "localhost";
        $user = "admincv";
        $password = "xAdminCV$2025";
        $databaseName = "PROYECTOCV";
        $charset = "utf8";*/

        $host = "127.0.0.1";
        $user = "root";
        $password = "";
        $databaseName = "costabd";
        $charset = "utf8";
        $options = [
            PDO:: ATTR_ERRMODE => PDO:: ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO:: FETCH_ASSOC
        ];
        $dsn = "mysql:host=$host;dbname=$databaseName;charset=$charset";
        $pdo = new PDO( $dsn, $user, $password, $options );
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;

    }
}


?>