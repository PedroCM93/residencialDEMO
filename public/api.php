<?php
// Set headers for CORS and JSON response
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}
// Include the two models for the endpoints ( getOwnerData and getTransactionData )
require_once __DIR__ . '/../app/models/Owner.php';
require_once __DIR__ . '/../app/models/Transaction.php';
// Initialize the models
try {
    $ownerModel = new Owner();
    $transactionModel = new Transaction();
} catch (Exception $e) {
    sendResponse(null, 500, 'Database connection error: ' . $e->getMessage());
}
// Method to get the response of the API
function sendResponse(?array $data, int $status = 200, string $message = ''): void {
    http_response_code($status);
    echo json_encode([
        'status' => $status,
        'message' => $message,
        'data' => $data
    ]);
    exit;
}

// Safe wrapper functions that handle owners request error
function safeGetOwnerById(Owner $ownerModel, int $ownerId): array|bool {
    try {
        return $ownerModel->findById($ownerId);
    } catch (TypeError $e) {
        // If we get a type error, it means the record wasn't found (returned false)
        return false;
    }
}

// And also for the transactions
function safeGetTransactionData(Transaction $transactionModel, int $transactionId): array|bool {
    try {
        return $transactionModel->getReceiptData($transactionId);
    } catch (TypeError $e) {
        // If we get a type error, it means the record wasn't found (returned false)
        return false;
    }
}

// Get the request method
$method = $_SERVER['REQUEST_METHOD'];

try {
    switch($method) :
        case 'POST':
            handlePostRequest($ownerModel, $transactionModel);
            break;

        default:
            sendResponse(null, 405, 'Method not allowed');
            break;
    endswitch;
} catch (Exception $e) {
    sendResponse(null, 500, 'Server error: ' . $e->getMessage());
}


// Deals with te POST request
function handlePostRequest(Owner $ownerModel, Transaction $transactionModel): void {
    // Get JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input || !is_array($input)) 
        sendResponse(null, 400, 'Invalid JSON input');
    // Defines the endpoint
    $endpoint = $input['endpoint'] ?? '';
    
    switch($endpoint) {
        case 'getOwnerData':
            getOwnerData($ownerModel, $input);
            break;
        case 'getTransactionData':
            getTransactionData($transactionModel, $input);
            break;
        default:
            sendResponse(null, 400, 'Invalid endpoint');
            break;
    }
}

// Get the owner's data and also handle with possible errors
function getOwnerData(Owner $ownerModel, array $input): void {
    // Validate required fields
    if (!isset($input['ownerId']) || !is_numeric($input['ownerId'])) {
        sendResponse(null, 400, 'Missing or invalid  parameter');
    }
    
    $ownerId = (int)$input['ownerId'];
    
    if ($ownerId <= 0) {
        sendResponse(null, 400, 'Invalid owner ID. Must be a positive integer.');
    }
    
    try {
        // Use safe wrapper function
        $ownerData = safeGetOwnerById($ownerModel, $ownerId);
        
        // Check if owner data is valid
        if ($ownerData && is_array($ownerData) && !empty($ownerData)) {
            // Forms the response
            $formattedResponse = [
                'id' => $ownerData['ID'] ?? $ownerId,
                'name' => $ownerData['NAME'] ?? '',
                'genre' => $ownerData['GENRE'] ?? '',
                'email' => $ownerData['EMAIL'] ?? '',
                'status' => $ownerData['STATUS'] ?? ''
            ];
            
            sendResponse($formattedResponse, 200, 'Owner data retrieved successfully');
        } else {
            sendResponse(null, 404, 'Owner not found');
        }
        
    } catch (Exception $e) {
        sendResponse(null, 500, 'Error retrieving owner data: ' . $e->getMessage());
    }
}

//  Also almost the same for the transaction endpoint 

function getTransactionData(Transaction $transactionModel, array $input): void {
    // Validate required fields
    if (!isset($input['transactionId']) || !is_numeric($input['transactionId'])) {
        sendResponse(null, 400, 'Missing or invalid parameter');
    }
    
    $transactionId = (int)$input['transactionId'];
    
    if ($transactionId <= 0) {
        sendResponse(null, 400, 'Invalid transaction ID. Must be a positive integer.');
    }
    
    try {
        // Use safe wrapper function
        $transactionData = safeGetTransactionData($transactionModel, $transactionId);
        
        // Check if transaction data is valid
        if ($transactionData && is_array($transactionData) && !empty($transactionData)) {
            // Forms the response
            $formattedResponse = [
                'id' => $transactionData['RECEIPTID'] ?? $transactionId,
                'ownerId' => $transactionData['OWNERID'] ?? '',
                'ownerName' => $transactionData['OWNERNAME'] ?? '',
                'condominiumNumber' => $transactionData['CONDOMINIUMNUMBER'] ?? '',
                'towerNumber' => $transactionData['TOWERNUMBER'] ?? '',
                'paymentDate' => $transactionData['PAYMENTDATE'] ?? '',
                'currency' => $transactionData['CURRENCY'] ?? '',
                'currencyAmount' => $transactionData['CURRENCYAMOUNT'] ?? '',
                'amount' => $transactionData['IMPORT'] ?? '',
                'paymentType' => $transactionData['PAYMENTTYPE'] ?? '',
                'bankAccount' => $transactionData['BANKACCOUNT'] ?? '',
                'documentType' => $transactionData['DOCUMENTTYPE'] ?? '',
                'concept' => $transactionData['CONCEPT'] ?? '',
                'paidCapital' => $transactionData['PAIDCAPITAL'] ?? '',
                'discount' => $transactionData['DISCOUNT'] ?? 0,
                'surcharge' => $transactionData['SURCHARGE'] ?? 0,
                'surchargeBalance' => $transactionData['SURCHARGEBALANCE'] ?? 0,
                'receiptBalance' => $transactionData['RECEIPTBALANCE'] ?? 0
            ];
            
            sendResponse($formattedResponse, 200, 'Transaction data retrieved successfully');
        } else {
            sendResponse(null, 404, 'Transaction not found');
        }
        
    } catch (Exception $e) {
        sendResponse(null, 500, 'Error retrieving transaction data: ' . $e->getMessage());
    }
}
?>