<?php
require_once( __DIR__ . "/../../core/Database.php");
class Document{
    private PDO $connection;

    public function __construct(){
        $this->connection =  Database::connection();
    }
    public function getAll(): ?array{
        $getDocumentsQuery = " SELECT * FROM DOCUMENTS ORDER BY DOCUMENT ASC ";
        $stmt = $this->connection->prepare( $getDocumentsQuery );
        $stmt->execute();
        return $stmt->fetchAll() ?? null;
    }
}



?>