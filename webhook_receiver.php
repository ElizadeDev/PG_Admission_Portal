<?php
require_once ("includes/connection.php");
// Start the session if needed
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}


// Log incoming request data (for debugging purposes, remove this in production)
file_put_contents('webhook_log.txt', file_get_contents('php://input') . PHP_EOL, FILE_APPEND);

// Function to sanitize incoming data
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// Check the request method
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the raw POST data
    $input = file_get_contents('php://input');
    // Decode the JSON data into an associative array
    $data = json_decode($input, true);

    // Check if the data is not null and is an array
    if ($data && is_array($data)) {
        // Sanitize and process the data
        $trans_no = isset($data['rrr']) ? sanitize($data['rrr']) : '';
        $amount = isset($data['amount']) ? sanitize($data['amount']) : '';
        $email = isset($data['payerEmail']) ? sanitize($data['payerEmail']) : '';
        $trans_id = isset($data['orderId']) ? sanitize($data['orderId']) : '';
        $cdate = isset($data['transactiondate']) ? sanitize($data['transactiondate']) : '';
        $description = isset($data['paymentDescription']) ? sanitize($data['paymentDescription']) : '';

         //Retrieve the user ID associated with the transaction ID
         global $db;
         $result = $db->query("SELECT id FROM payment WHERE trans_id='$trans_id'");

        // Check for required fields
        if ($result && $row = $result->fetch_assoc()) {
            $userId = $row['id'];

            $updatePayment = $db->query("UPDATE payment SET amount='$amount', trans_no='$trans_no', success= 0, description='$description',
            status_reason='Payment Successful', message='Payment Successful', ctime='$cdate'
            WHERE trans_id='$trans_id'") or die(mysqli_error($db));
            //Update the user table...
            $db->query("UPDATE user SET ispaid = 1 WHERE id='$userId'") or die('Cannot Connect to Server');
            http_response_code(200); // OK
        } else {
            http_response_code(400); // Bad Request
        }
    } else {
        // Invalid JSON or empty payload
        $response = ['status' => 'error', 'message' => 'Invalid JSON or empty payload'];
        http_response_code(400); // Bad Request
    }
} else {
    // Invalid request method
    $response = ['status' => 'error', 'message' => 'Invalid request method'];
    http_response_code(405); // Method Not Allowed
}

?>
