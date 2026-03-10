<?php 
    session_start(); ob_start();
    require_once("includes/connection.php");  
    require_once("includes/class.php");

    $allqualities = $db->query("SELECT * FROM quailtytb");
    
    $count = 1;
    while($result = mysqli_fetch_assoc($allqualities))
    {
        $ulList = '<option value=' .$result["sn"].'>'.$result["quality"].' </option>';   
        $count ++;
        echo $ulList;
    }
   
?>
   
  
