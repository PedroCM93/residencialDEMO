<?php

// Class with a static function that returns a PDO object 
include_once( __DIR__ . "/../../core/Database.php");
class Owner{
    // Object that allows all the database querys 
    private PDO $connection;
    // Construct will always establish a PDO Object in this class connection 
    public function __construct(){
        $this->connection =  Database::connection();
    }


    // To get a receipt by the folio number
    public function findById( int $ownerId ): ?array{
        //$findByIdQuery = "  SELECT * from Propietarios p WHERE IdPropietario = ?";
        $findByIdQuery = "  SELECT * FROM OWNERS WHERE ID = ? ";
        $stmt = $this->connection->prepare( $findByIdQuery );
        $stmt->execute( [ $ownerId ] );
        return $stmt->fetch() ?? null;
    }

    public function getAll( int $towerNumber ) :? array{
        $getOwnersQuery = " SELECT O.ID AS OWNERID, O.NAME AS OWNERNAME, OC.CONDOMINIUM AS CONDOMINIUMNUMBER
                            FROM OWNERS O
                            INNER JOIN OWNERS_CONDOMINIUMS OC ON O.ID = OC.OWNER
                            WHERE OC.TOWER = ?
                            ORDER BY O.NAME ASC ";
        $stmt = $this->connection->prepare( $getOwnersQuery );
        $stmt->execute( [ $towerNumber ] );
        return $stmt->fetchAll() ?? null;
    }

}

?>