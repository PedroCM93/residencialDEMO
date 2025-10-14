<?php

require_once( __DIR__ . "/../../core/Database.php");
class BankAccount{
    private PDO $connection;

    public function __construct(){
        $this->connection =  Database::connection();
    }

    public function getAll(): ?array{
        $getBankAccountsQuery = " SELECT * FROM BANK_ACCOUNTS ORDER BY NAME ASC ";
        $stmt = $this->connection->prepare( $getBankAccountsQuery );
        $stmt->execute();
        return $stmt->fetchAll() ?? null;
    }
}

?>