<?php 
    session_start(); ob_start();
    require_once("includes/connection.php");  
    require_once("includes/class.php");

    if(isset($_POST['desc'])){
        $desc = $_POST['desc'];
          $fetchamount = $db->query("SELECT * FROM progpayment WHERE description = '$desc'");
            $result = $fetchamount->fetch_assoc();
             echo $result['amount']; //return amount
    }
  

?>