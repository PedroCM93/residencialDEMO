<?php
class Database{
    public static function connection(): PDO {

        $host = "127.0.0.1";
        $user = "root";
        $password = "";
        $databaseName = "demoresidencial";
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