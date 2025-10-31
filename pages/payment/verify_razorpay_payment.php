<?php
session_start();

require('razorpay-php-master/Razorpay.php');

use Razorpay\Api\Api;

header('Content-Type: application/json');

$keyId     = getenv('rzp_test_RLJMjJZTQtLlPt');
$keySecret = getenv('HyCcR70F7EA2cuiRjy93ya9s');

$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['razorpay_order_id'], $input['razorpay_payment_id'], $input['razorpay_signature'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid request']);
    exit;
}

$api = new Api($keyId, $keySecret);

try {
    $api->utility->verifyPaymentSignature($input);

    // ✅ Update database with payment success
    // savePayment($input['razorpay_payment_id'], $input['razorpay_order_id']);

    echo json_encode(['success' => true, 'payment_id' => $input['razorpay_payment_id']]);
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
