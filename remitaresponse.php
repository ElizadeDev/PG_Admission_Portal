<?php
    session_start(); ob_start();
    require_once("includes/connection.php");  
    require_once("includes/class.php");

    // Check if the POST request contains the expected data
    if(isset($_POST['paymentReference']) && isset($_POST['processorId'])&& isset($_POST['transactionId']) && isset($_POST['message']) && isset($_POST['amount'])) {
        // Retrieve the values from the POST data
        $paymentReference = $_POST['paymentReference'];
        $processorId = $_POST['processorId'];
        $transactionId = $_POST['transactionId'];
        $message = $_POST['message'];
        $amount = $_POST['amount'];
        $amount = floor($amount / 1000) * 1000;
        $desc = 'PG Application Form';

        $id = $pro->Uid();
        $ctime = time();
        $formattedTime = date('d/m/Y H:i:s', $ctime);

        //check if the actual payment is being paid ..
        $critism = $db->query("SELECT * FROM progpayment WHERE  description = '$desc'");
        $result = $critism->fetch_assoc();
        
        //check if the transaction is not successful..
        if (strtolower($message) != "successful" && strtolower($message) != "")
        {
            $_SESSION['report2'] = "Payment Not Successful!! If your account is debited Kindly contact us: {$message}";
            $response = array("status" => "failure", "message" => "Payment Not Successful!! If your account is debited Kindly contact us");
                // header('location: login.php');
        }
            
        elseif((!empty($transactionId)) && ((strtolower($message) == "successful")||(strtolower($message) == "")))
        {
            //if the transaction is successful update the payment table..
            $updatePayment = $db->query("UPDATE payment SET amount='$amount', trans_no='$paymentReference', success='0', description='',
                status_reason='Payment Successful', message='$message', ctime='$formattedTime'
                WHERE id='$id' AND trans_id='$transactionId'") or die(mysqli_error($db));
            //Update the user table...
            $updateuser = $db->query("UPDATE user SET ispaid=1 WHERE id='$id'") or die('Cannot Connect to Server');
            $response = array("status" => "success", "message" => "Payment saved successfully!");
            // header('location: index.php');
        }
        else
        {
            $_SESSION['report2'] = 'Invalid Transaction';
            $response = array("status" => "failure", "message" => "Invalid Transaction!");
            // header('location: login.php');
        }

    } else {
        $response = array("status" => "failure", "message" => "Missing transaction data");
    }
    // Send the response as JSON
    header('Content-Type: application/json');
    echo json_encode($response);
   
?>