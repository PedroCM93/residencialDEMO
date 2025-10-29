<?php

// Class with a static function that returns a PDO object 
include_once( __DIR__ . "/../../core/Database.php");
require_once( __DIR__ . "/../models/Owner.php");

class Transaction{
    // Object that allows all the database querys 
    private PDO $connection;
    private Owner $myOwner;
    // Construct will always establish a PDO Object in this class connection 
    public function __construct(){
        $this->connection =  Database::connection();
        $this->myOwner = new Owner();
    }

    // Get all the transactions with its respective concept 
    public function getAll(): ?array{
        $getAllReceiptsQuery = "    SELECT	r.Folio AS FOLIO,  r.ClaveDocumento  AS CLAVEDOCUMENTO, d.Nombre AS DOCUMENTO, r.Fecha AS FECHA, r.FechaVence AS FECHAVIGENCIA,
		                                    r.FechaRecargo AS FECHARECARGO, r.RecargosAcumulados AS RECARGOSACUMULADOS, r.SaldoInsoluto AS SALDOINSOLUTO,
		                                    r.SaldoRecargo AS SALDORECARGO, csc.Descripcion AS SUBCONDOMINIO, p.RazonSocial AS NOMBRESOCIO
                                    FROM Recibo r 
                                    INNER JOIN Documento d ON d.Clave = r.ClaveDocumento 
                                    INNER JOIN Propietarios p ON p.IdPropietario = r.ClavePropietario 
                                    INNER JOIN Condominios_SubCondominios csc ON csc.Clave = r.Propiedad 
                                    ORDER BY FECHA DESC";
        $stmt = $this->connection->prepare( $getAllReceiptsQuery );
        $stmt->execute();
        return $stmt->fetchAll() ?? null;
    }

    public function getOwnerReceipts( int $ownerId ): ?array {
        // Get all the receipts for one owner by its ID, and only the payments ( TYPE = 1 ) not the debts
        $getOwnerReceiptsQuery = "  SELECT	T.ID AS FOLIO, D.ABBREVIATION AS DOCUMENTTYPE, T.DATE AS PAYMENTDATE, T.AMOUNT AS AMOUNT,
		                            D.DOCUMENT AS DOCUMENT
                                    FROM TRANSACTIONS T
                                    INNER JOIN DOCUMENTS D ON D.ID = T.DOCUMENT_TYPE 
                                    WHERE T.OWNER =  ? AND T.TYPE = 1";
        $stmt = $this->connection->prepare( $getOwnerReceiptsQuery );
        $stmt->execute( [ $ownerId ]);
        return $stmt->fetchAll() ?? null;
    }

    public function getOwnersAccounts( int $towerNumber ): ?array{
        /*$getAllPartnersAccountQuery = " SELECT DISTINCT P.IDPROPIETARIO AS PARTNERID, CONCAT( PC.ClaveCondominio ,' ', PC.Descripcion) AS CONDOMINIUM, P.RAZONSOCIAL  AS PARTNERNAME
                                        FROM Cobros C
                                        INNER JOIN Propietarios P ON P.IdPropietario = C.ClavePropietario 
                                        INNER JOIN Propietarios_Condominios PC ON PC.ClavePropietario = P.IdPropietario 
                                        ORDER BY PARTNERNAME ASC ";
        /*$getAllPartnersAccountQuery = " SELECT DISTINCT P.RazonSocial AS PARTNERNAME,  p.IdPropietario AS PARTNERID
                                        FROM Recibo r 
                                        INNER JOIN Documento d ON d.Clave = r.ClaveDocumento 
                                        INNER JOIN Propietarios p ON p.IdPropietario = r.ClavePropietario 
                                        INNER JOIN Condominios_SubCondominios csc ON csc.Clave = r.Propiedad 
                                        ORDER BY p.RazonSocial ASC ";*/
        // Get the owners list, depend on the tower selected 
        /*$getOwnersList = "  SELECT DISTINCT O.ID AS OWNERID, O.NAME AS OWNERNAME
                            FROM OWNERS_CONDOMINIUMS OC
                            INNER JOIN OWNERS O ON O.ID = OC.OWNER 
                            WHERE TOWER = ?
                            ORDER BY O.NAME ";*/
        $getOwnersList = "  SELECT DISTINCT O.ID AS OWNERID, O.NAME AS OWNERNAME, CONCAT('D-', C.NUMBER) AS CONDOMINUMNUMBER
                            FROM OWNERS_CONDOMINIUMS OC
                            INNER JOIN OWNERS O ON O.ID = OC.OWNER 
                            INNER JOIN CONDOMINIUMS C ON C.ID = OC.CONDOMINIUM 
                            WHERE TOWER = ?
                            ORDER BY O.NAME " ;                           
        $stmt = $this->connection->prepare( $getOwnersList );
        $stmt->execute([ $towerNumber ]);
        return $stmt->fetchAll();
    }

    // Edit one folio based in the Folio number of it
    public function edit( array $data, int $receiptFolio ): bool {
        $editReceiptQuery = " UPDATE TRANSACTIONS 
                                SET AMOUNT = ?, OBSERVATIONS = ? 
                                WHERE ID = ? ";
        $stmt = $this->connection->prepare( $editReceiptQuery );
        return $stmt->execute( [ $data['amount'], $data['observations'], $receiptFolio ] );    
    }
    // Delete one receipt with the folio number of it 
    public function delete( int $receiptFolio ): bool{
        $deleteReceiptQuery = " DELETE FROM TRANSACTIONS WHERE ID = ? ";
        $stmt = $this->connection->prepare( $deleteReceiptQuery );
        return $stmt->execute( [ $receiptFolio ] );
    }
    // Insert a receipt 
    public function insert( array $data ): bool {
        $insertNewReceiptQuery = "  INSERT INTO Recibo( ClaveDocumento, Estatus, Fecha, DiasVencen, FechaVence, ClavePropietario, Divisa, TipoCambio, Subtotal, Descuento, 
                                                        Total, TotalPartidas, Notas, Elaborado, Recargo, DescuentoPago, Saldo, Cargo, Propiedad, Consecutivo, FechaRecargo, abonos, 
                                                        FechaAbono, RecargosAcumulados, SaldoInsoluto, SaldoRecargo)
                                    VALUES( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?) ";
        $stmt = $this->connection->prepare( $insertNewReceiptQuery );
        return $stmt->execute( [    $data['ClaveDocumento'], $data['Estatus'], $data['Fecha'], $data['DiasVencen'], $data['FechaVence'], $data['ClavePropietario'], $data['Divisa'], 
                                    $data['TipoCambio'],$data['Subtotal'],$data['Descuento'], $data['Total'],$data['TotalPartidas'],$data['Notas'],
                                    $data['Elaborado'], $data['Recargo'],$data['DescuentoPago'],$data['Saldo'],$data['Cargo'],$data['Propiedad'],$data['Consecutivo'],
                                    $data['FechaRecargo'],$data['abonos'],$data['FechaAbono'],$data['RecargosAcumulados'],$data['SaldoInsoluto'],$data['SaldoRecargo'] ] );
    }
    // To get a receipt by the folio number
    public function findByFolio( int $receiptFolio ): ?array{
        $findByFolioQuery = " SELECT * FROM TRANSACTIONS WHERE ID = ? ";
        $stmt = $this->connection->prepare( $findByFolioQuery );
        $stmt->execute( [ $receiptFolio ] );
        return $stmt->fetch() ?? null;
    }

    public function maintenanceTransaction( array $data ) : bool{
        $towerNumber = $data['TOWER'];
        // If the  maintenance quota applies just for one owner
        if( $data['OWNER'] != "" ){
            $insertNewMaintenanceQuery = "    INSERT INTO TRANSACTIONS ( TYPE , OWNER, CONCEPT, DATE, TIME, AMOUNT, BANK_ACCOUNT, OBSERVATIONS, PAYMENT_METHOD, CHARGE, DISCOUNT, DOCUMENT_TYPE, APPLIED_DATE, LIMIT_DATE)
                                            VALUES( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? ,? , ? ) ";
            $stmt = $this->connection->prepare( $insertNewMaintenanceQuery );
            $result = $stmt->execute( [ 2, $data['OWNER'], 'Cuota de mantenimiento', date('Y-m-d'), date('H:s'), $data['AMOUNT'], 1, "CDM", 1, 0, 0, 1, $data['APPLIED_DATE'], $data['LIMIT_DATE'] ] );
            return $result;
        }
        else{ // I<f the maintenance quota applies for all the owners, then will do for all the owners by tower
            $owners =  array_column( $this->myOwner->getAll( $towerNumber ), 'OWNERID' );
            foreach( $owners as $owner ):
                            $insertNewMaintenanceQuery = "    INSERT INTO TRANSACTIONS ( TYPE , OWNER, CONCEPT, DATE, TIME, AMOUNT, BANK_ACCOUNT, OBSERVATIONS, PAYMENT_METHOD, CHARGE, DISCOUNT, DOCUMENT_TYPE, APPLIED_DATE, LIMIT_DATE)
                                            VALUES( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? ,? , ? ) ";
                $stmt = $this->connection->prepare( $insertNewMaintenanceQuery );
                $result = $stmt->execute( [ 2, $owner, 'Cuota de mantenimiento', date('Y-m-d'), date('H:s'), $data['AMOUNT'], 1, "CDM", 1, 0, 0, 1, $data['APPLIED_DATE'], $data['LIMIT_DATE'] ] );
            endforeach;
            return true;
        }
    }

    public function newPaymentTransaction( array $data ) : bool{
        $insertNewPaymentQuery = "    INSERT INTO TRANSACTIONS ( TYPE , OWNER, DEBT_CONCEPT, DATE, TIME, AMOUNT, BANK_ACCOUNT, OBSERVATIONS, PAYMENT_METHOD, CHARGE, DISCOUNT, DOCUMENT_TYPE, INSTALLMENTS, CONCEPT )
                                        VALUES( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? ,?, ? ) ";
        $stmt = $this->connection->prepare( $insertNewPaymentQuery );
        return $stmt->execute( [ 1, $data['OWNER'], $data['CONCEPT'], date('Y-m-d'), date('H:s'), $data['AMOUNT'], $data['BANK_ACCOUNT'], $data['OBSERVATIONS'], $data['PAYMENT_METHOD'], 0, null, $data['DOCUMENT_TYPE'], $data['INSTALLMENTS'], " " ] );           
    }

    public function getOwnerDebts( int $ownerId ): ?array{
        // Get all the debt concepts for one owner by its ID
        $getOwnerDebtQuery = "  SELECT * FROM TRANSACTIONS T 
                                WHERE T.OWNER = ? and T.type = ? ";
        $stmt = $this->connection->prepare( $getOwnerDebtQuery );
        $stmt->execute( [ $ownerId, 2 ] ); // Type 2 are the debts 
        return $stmt->fetchAll() ?? null;
    }


    public function getReceiptData( int $receiptId ): ?array{
        $getReceiptDataQuery = "    SELECT	T.ID as RECEIPTID, O.NAME as OWNERNAME, 
                                            CONCAT('D-',C.`NUMBER`) as CONDOMINIUMNUMBER,OC.TOWER as TOWERNUMBER,
                                            O.ID as OWNERID, O.NAME as OWNERNAME, T.`DATE` as PAYMENTDATE,'MXN' as CURRENCY, 
                                            '1' as CURRENCYAMOUNT,T.AMOUNT as IMPORT, PM.`METHOD` as PAYMENTTYPE, '-' as REFERENCECONCEPT, 
                                            BA.NAME as BANKACCOUNT,CONCAT(D.ABBREVIATION, '-', D.DOCUMENT) as DOCUMENTTYPE, 
                                            if(T.CONCEPT != '', T.CONCEPT, '-') as CONCEPT, T.AMOUNT as PAIDCAPITAL,
                                            if(T.DISCOUNT is not null, T.DISCOUNT, 0 ) as DISCOUNT, T.CHARGE as SURCHARGE, 
                                            T.CHARGE as SURCHARGEBALANCE, T.CHARGE as RECEIPTBALANCE
        	                        FROM TRANSACTIONS T
                                    INNER JOIN OWNERS O ON O.ID = T.OWNER
                                    INNER JOIN OWNERS_CONDOMINIUMS OC ON OC.OWNER =  O.ID 
                                    INNER JOIN CONDOMINIUMS C ON C.ID  = OC.CONDOMINIUM 
                                    INNER JOIN payment_methods PM ON PM.ID  = T.payment_method 
                                    INNER JOIN BANK_ACCOUNTS BA ON BA.ID = T.BANK_ACCOUNT 
                                    INNER JOIN DOCUMENTS D ON D.ID  = T.DOCUMENT_TYPE 
                                    WHERE T.ID = ?";
        $stmt = $this->connection->prepare( $getReceiptDataQuery );
        $stmt->execute( [ $receiptId ] );
        return $stmt->fetch() ?? null;
    }

}

?>