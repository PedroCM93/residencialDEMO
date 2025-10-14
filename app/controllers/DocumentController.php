<?php

require_once( __DIR__ . "/../models/Document.php");
class DocumentController{
    private Document $myDocument;

    public function __construct(){
        $this->myDocument = new Document();
    }

    public function getDocuments(): void{
        $documents = $this->myDocument->getAll();
        header('Content-Type: application/json');
        echo json_encode($documents ?? []);
    }
}

?>