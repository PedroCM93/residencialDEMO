<?php

// Incluye el autoloader de Composer
require __DIR__ . '../../../../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

// --- 1. CONFIGURACIÓN DE ARCHIVOS ---
$templateFileName = "../public/assets/templates/CollectionReceipt.xlsx";



/*T.ID as RECEIPTID, O.NAME as OWNERNAME, CONCAT('D-',C.`NUMBER`) as CONDOMINIUMNUMBER ,OC.TOWER as TOWERNUMBER,
        			O.ID as OWNERID, O.NAME as OWNERNAME, T.`DATE` as PAYMENTDATE, 'MXN' as CURRENCY, '1' as CURRENCYAMOUNT,
        			T.AMOUNT as IMPORT, PM.`METHOD` as PAYMENTTYPE, '-' as REFERENCECONCEPT, BA.NAME as BANKACCOUNT,
        			CONCAT(D.ABBREVIATION, '-', D.DOCUMENT) as DOCUMENTTYPE, if(T.CONCEPT != '', T.CONCEPT, '-') as CONCEPT, T.AMOUNT as PAIDCAPITAL,
        			if(T.DISCOUNT is not null, T.DISCOUNT, 0 ) as DISCOUNT, T.CHARGE as SURCHARGE, T.CHARGE as SURCHARGEBALANCE, T.CHARGE as RECEIPTBALANCE*/

// --- 2. DATOS FICTICIOS PARA LA GENERACIÓN (Solo el primer registro se usará) ---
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


// Seleccionamos SOLO el primer registro para procesar.
$record = $recordsToGenerate[0]; 

// --- 3. CARGAR LA PLANTILLA XLSX ---
try {
    $reader = IOFactory::createReader('Xlsx');
    $templateSpreadsheet = $reader->load($templateFileName);
    
} catch (\Exception $e) {
    die('Error al cargar la plantilla: ' . $e->getMessage() . "\nAsegúrate de que el archivo XLSX esté presente y se llame " . $templateFileName . ".\n");
}

// --- 4. PROCESAR LOS DATOS Y GENERAR EL ARCHIVO ---

// Clonar la hoja de cálculo original
$newSpreadsheet = clone $templateSpreadsheet;
$newSheet = $newSpreadsheet->getActiveSheet(); 

// Obtener las coordenadas máximas de la hoja para iterar
$highestRow = $newSheet->getHighestRow();
$highestColumn = $newSheet->getHighestColumn();
$highestColumnIndex = Coordinate::columnIndexFromString($highestColumn);

// Iterar sobre todas las celdas para buscar y reemplazar las variables
for ($row = 1; $row <= $highestRow; $row++) {
    for ($col = 1; $col <= $highestColumnIndex; $col++) {
        
        // Generar la coordenada de texto ('A1', 'B5', etc.)
        $columnString = Coordinate::stringFromColumnIndex($col);
        $cellCoordinate = $columnString . $row;
        
        $cell = $newSheet->getCell($cellCoordinate);
        $cellValue = $cell->getValue();

        // Solo procesar valores de texto (cadenas de caracteres)
        if (is_string($cellValue)) {
            
            $updatedValue = $cellValue;
            $replacementOccurred = false;

            // Reemplazar todas las variables ($...)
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

// --- 5. GUARDAR EL NUEVO ARCHIVO (XLSX) ---
// El nombre del archivo se basa en el folio del único registro.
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