<?php
require_once( __DIR__ . "/../models/PaymentMethod.php");

class PaymentMethodController{
    private PaymentMethod $myPaymentMethod;

    public function __construct(){
        $this->myPaymentMethod = new PaymentMethod();
    }

    public function getPaymentMethods(): void{
        $paymentMethods = $this->myPaymentMethod->getAll();
        header('Content-Type: application/json');
        echo json_encode($paymentMethods ?? []);
    }
}



?>