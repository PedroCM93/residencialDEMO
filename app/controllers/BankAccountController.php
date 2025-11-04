<?php

require_once( __DIR__ . "/../models/BankAccount.php");

class BankAccountController{
    private BankAccount $myBankAccount;

    public function __construct(){
        $this->myBankAccount = new BankAccount();
    }

    public function getBankAccounts(): void{
        $bankAccounts = $this->myBankAccount->getAll();
        header('Content-Type: application/json');
        echo json_encode($bankAccounts ?? []);
    }
}



?>