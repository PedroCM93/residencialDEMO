<?php
// Class with a static function that returns a PDO object 
include_once( __DIR__ . "/../../core/Database.php");

class PaymentMethod{
    private PDO $connection;

    public function __construct(){
        $this->connection =  Database::connection();
    }

    public function getAll(): ?array{
        $getPaymentMethodsQuery = " SELECT * FROM PAYMENT_METHODS ORDER BY METHOD ASC ";
        $stmt = $this->connection->prepare( $getPaymentMethodsQuery );
        $stmt->execute();
        return $stmt->fetchAll() ?? null;
    }
}
?>