<?php

require_once( __DIR__ . "/../models/Owner.php");
require_once( __DIR__ . "/../models/Transaction.php");

class OwnerController{
    private Owner $myOwner;
    private Transaction $myTransaction;

    public function __construct(){
        $this->myOwner = new Owner();
        $this->myTransaction = new Transaction();
    }


    public function getOwnerData(): void{
        $ownerData = $this->myOwner->findById($_POST['ownerId']);
        header('Content-Type: application/json');
        echo json_encode($ownerData ?? []);
    }

    public function getOwnerTabsContent(): void {
        include_once( __DIR__ . "/../views/components/ownerReceiptsTabs.php");
    }

    public function getOwnerTableContent(): void {
        $ownerId = $_POST['ownerId'];
        $ownerReceipts = $this->myTransaction->getOwnerReceipts($ownerId);
        include_once( __DIR__ . "/../views/components/ownerReceiptsTable.php");
    }

    public function getOwners() : void{
        $towerNumber = $_POST['tower'];
        $owners = $this->myOwner->getAll( $towerNumber );
        include_once( __DIR__ . "/../views/components/ownersTransactionsSelector.php");
    }


}

?>