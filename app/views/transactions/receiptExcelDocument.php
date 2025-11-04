<?php

// Include the autoload
require __DIR__ . '../../../../vendor/autoload.php';
//Then the classes 
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

//Indicates the file template to build the receipts
$templateFileName = "../public/assets/templates/CollectionReceipt.xlsx";

// Establish the data to display in the receipt
$recordsToGenerate = [
    [
        'id' => $receiptData['RECEIPTID'],
        '$towerNumber' => $receiptData['TOWERNUMBER'],
        '$property' => $receiptData['CONDOMINIUMNUMBER'],
        '$section' => $receiptData['TOWERNUMBER'],
        '$ownerId' => $receiptData['OWNERID'],
        '$ownerName' => $receiptData['OWNERNAME'],
        '$paymentDate' => $receiptData['PAYMENTDATE'],
        '$folioId' => $receiptData['RECEIPTID'],
        '$currency' => $receiptData['CURRENCY'],
        '$amountCurrency' => $receiptData['CURRENCYAMOUNT'],
        '$import' => $receiptData['IMPORT'],
        '$paymentType' => $receiptData['PAYMENTTYPE'],
        '$referenceConcept' => $receiptData['REFERENCECONCEPT'],
        '$bankAccount' =>  $receiptData['BANKACCOUNT'],
        '$document' => $receiptData['DOCUMENTTYPE'],
        '$concept' => $receiptData['CONCEPT'],
        '$paidCapital' => $receiptData['PAIDCAPITAL'],
        '$discount' => $receiptData['DISCOUNT'],
        '$surcharge' => $receiptData['SURCHARGE'],
        '$surchargeBalance' => $receiptData['SURCHARGEBALANCE'],
        '$receiptBalance' =>  $receiptData['RECEIPTBALANCE']
    ]
];


//Establish the record( the data )
$record = $recordsToGenerate[0]; 

// Load the template 
try {
    $reader = IOFactory::createReader('Xlsx');
    $templateSpreadsheet = $reader->load($templateFileName);
    
} catch (\Exception $e) {
    die('Error al cargar la plantilla: ' . $e->getMessage() . "\nAsegúrate de que el archivo XLSX esté presente y se llame " . $templateFileName . ".\n");
}



// We'll clone the template to put the right data
$newSpreadsheet = clone $templateSpreadsheet;
$newSheet = $newSpreadsheet->getActiveSheet(); 

// Get the maximum row and column 
$highestRow = $newSheet->getHighestRow();
$highestColumn = $newSheet->getHighestColumn();
$highestColumnIndex = Coordinate::columnIndexFromString($highestColumn);

// Search on all the xlsx ( the cloned one ) to replace the data
for ($row = 1; $row <= $highestRow; $row++) {
    for ($col = 1; $col <= $highestColumnIndex; $col++) {
        

        $columnString = Coordinate::stringFromColumnIndex($col);
        $cellCoordinate = $columnString . $row;
        
        $cell = $newSheet->getCell($cellCoordinate);
        $cellValue = $cell->getValue();

        // Only process text string 
        if (is_string($cellValue)) {
            
            $updatedValue = $cellValue;
            $replacementOccurred = false;

            // This will do the data replacement
            foreach ($record as $key => $value) {
                if (strpos($key, '$') === 0 && strpos($cellValue, $key) !== false) {
                    $updatedValue = str_replace($key, $value, $updatedValue);
                    $replacementOccurred = true;
                }
            }

            if ($replacementOccurred) {
                $cell->setValue($updatedValue);
            }
        }
    }
}

// Puts some name on the generated xlsx file
$outputFileName = 'ReciboCobranza_' . $record['$folioId'] . '.xlsx';


// Clear output buffer
if (ob_get_contents()) {
    ob_clean();
}
//ob_clean();
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="plan_operativo_2025.xlsx"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($newSpreadsheet);
$writer->save('php://output');
exit;


?>