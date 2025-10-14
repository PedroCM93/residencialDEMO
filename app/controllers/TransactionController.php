<?php

require_once( __DIR__ . "/../models/Transaction.php");

class TransactionController{
    private Transaction $myTransaction;

    public function __construct(){
        $this->myTransaction = new Transaction();
    }

    public function index(): void {
        $towerNumber = $_GET['tower']; // Stoers the tower number 
        $partners = $this->myTransaction->getOwnersAccounts($towerNumber);
        //$partners = $this->myReceipt->getPartnersAccounts();
        include_once( __DIR__ . "/../views/transactions/index.php");
    }



    public function ownerReceipts(): void{
        $ownerId = $_POST['ownerId'];
        $ownerReceipts = $this->myTransaction->getOwnerReceipts($ownerId);
        header('Content-Type: application/json');
        echo json_encode($ownerReceipts ?? []);
    }


    // Store the nmaintenance quota data into the transactions table
    public function newMaintenanceTransaction(): void{
        $maintenanceData = $_POST;
        $result = $this->myTransaction->maintenanceTransaction( $maintenanceData );
        if( $result ){
            echo json_encode([
                "success" => true,
                "message" => "Cuota implementada con éxito!"
            ]);
        }
        else{
            echo json_encode([
                "success" => false,
                "message" => "No se pudo realizar la transacción"
            ]);
        }
    }

    public function newPaymentTransaction(): void{
        $paymentData = $_POST;
        $result = $this->myTransaction->newPaymentTransaction( $paymentData );
        if( $result ){
            echo json_encode([
                "success" => true,
                "message" => "Abono realizado con éxito!"
            ]);
        }
        else{
            echo json_encode([
                "success" => false,
                "message" => "No se pudo realizar el abono"
            ]);
        }
    }




}

?>