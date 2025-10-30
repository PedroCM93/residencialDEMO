<?php
require __DIR__ . '../../../../vendor/autoload.php';
use Dompdf\Dompdf;
use Dompdf\Options;

// Object to establish the options of the PDF ( Like the image source type )
$options = new Options();
// To acces to local files
$options->set('isRemoteEnabled', true); 
// Establish the base directory
$options->set('chroot', __DIR__); 
// Increase the time to wait in case the image is too large
$options->set('defaultMediaType', 'all'); 
$options->set('isFontSubsettingEnabled', true); 

//global $options; // Access to the global options inside the function
$html = file_get_contents("../public/assets/templates/collectionReceiptHtml.html");
// Replace all the data contained in the HTTML file
$html = str_replace(
    [   '$id', '$towerNumber', '$property', '$section', '$ownerId', '$ownerName', '$paymentDate', '$folioId', '$currency', '$amountCurrency',
        '$import', '$paymentType', '$referenceConcept', '$bankAccount', '$document', '$concept', '$paidCapital', '$discount', '$surcharge',
        '$surchargeBalance', '$receiptBalance' ],
    [   $receiptData['RECEIPTID'], $receiptData['TOWERNUMBER'], $receiptData['CONDOMINIUMNUMBER'], $receiptData['TOWERNUMBER'], 
        $receiptData['OWNERID'], $receiptData['OWNERNAME'], $receiptData['PAYMENTDATE'], $receiptData['RECEIPTID'], $receiptData['CURRENCY'],
        $receiptData['CURRENCYAMOUNT'], $receiptData['IMPORT'], $receiptData['PAYMENTTYPE'], $receiptData['REFERENCECONCEPT'], 
        $receiptData['BANKACCOUNT'], $receiptData['DOCUMENTTYPE'], $receiptData['CONCEPT'], $receiptData['PAIDCAPITAL'], $receiptData['DISCOUNT'], 
        $receiptData['SURCHARGE'], $receiptData['SURCHARGEBALANCE'], $receiptData['RECEIPTBALANCE'] ],
    $html
);

// Build the PDF
$dompdf = new Dompdf($options); // Load the options to the PDF
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// Output
$dompdf->stream("documento.pdf", ["Attachment" => true]);


?>