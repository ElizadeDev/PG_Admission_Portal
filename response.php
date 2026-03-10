<?php
    session_start(); ob_start();
    require_once("includes/connection.php");  
    require_once("includes/class.php");
   
    if($_SERVER["REQUEST_METHOD"] == "GET") {

        if(isset($_GET['AMOUNT']) && isset($_GET['EMAIL'])&& isset($_GET['SUCCESS']) && isset($_GET['TRANSACTION_ID']))
        {

            //All this value are gotten via the url data sent back from etranzact..
            $amount = $_REQUEST['AMOUNT'];
            $email = $_REQUEST['EMAIL'];
            $success = $_REQUEST['SUCCESS'];
            $desc = $_REQUEST['DESCRIPTION'];
            $message = $_REQUEST['MESSAGE'];
            $trans_id = $_REQUEST['TRANSACTION_ID'];
            $reason = $_REQUEST['STATUS_REASON'];
            $trans_no = $_REQUEST['TRANS_NUM'];
            $card_no = $_REQUEST['CARD_NO'];
            $card_type = $_REQUEST['CARD_TYPE'];

            $id = $pro->Uid();
            $ctime = time();

            //check if the actual payment is being paid ..
            $critism = $db->query("SELECT * FROM progpayment WHERE  description = '$desc'");
            $result = $critism->fetch_assoc();
            
            //check if the transaction is not successful..
            if ($message == "Cancel" || $reason == "Cancel")
            {
                $_SESSION['report2'] = 'Payment Not Successfull!! If your account is debited Kindly contact us'; 
                 header('location: login.php');
            }
             
            elseif((!empty($trans_id)) && ($success == 0) && ($result['amount'] == $amount) 
                && ($message =='Payment Successful'))
            {
                //if the transaction is successful update the payment table..
                $updatePayment = $db->query("UPDATE payment SET amount='$amount', trans_no='$trans_no', card_no='$card_no',    success='$success', description='$desc', status_reason='$reason', card_type='$card_type', message='$message', ctime='$ctime'
                   WHERE id='$id' AND trans_id='$trans_id'") or die(mysqli_error($db));
                 //Update the user table...
                $updateuser = $db->query("UPDATE user SET ispaid=1 WHERE id='$id'") or die('Cannot Connect to Server');
                header('location: index.php');
             }
             else
             {
                 $_SESSION['report2'] = 'Invalid Transaction';
                 header('location: login.php');
             }
            
        }
        
    }
?>