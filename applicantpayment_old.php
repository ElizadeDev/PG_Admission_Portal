<?php //error_reporting(0);
    session_start(); ob_start();
    require_once("includes/connection.php");  
    require_once("includes/class.php");
    $id = $_SESSION['user_id'];
    $row = $pro->retainData('user', 'id', $id); //print json_encode($row); exit;  return data from user tb

    $payments = $db->query("SELECT * FROM progpayment");

//when the submit button is clicked ..insert some basic data into the payment table..
    if(isset($_POST['ConfirmPayment']))
    {

        $getUser = $db->query("SELECT * FROM user WHERE id='$id'");
        $rowData = $getUser->fetch_assoc();

        $ispaid = $rowData['ispaid'];
        $email = $_SESSION['email'];
        $trID = $pro->win_hash(15); //generate a changing transaction id
        //check if user has paid ...  if user has not paid keep inserting in the payment table..
        if($ispaid != 1)
        {
            $db->query("INSERT INTO payment(id,email,trans_id) VALUES('$id', '$email','$trID')");
        }
    }
   
?>
<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
        <title>Elizade University</title>
        <meta content="Admin Dashboard" name="description" />
        <meta content="Themesbrand" name="author" />
        <link rel="shortcut icon" href="assets/images/elizlogo.jpg">
        <!--Jquery steps CSS -->
        <!-- <link rel="stylesheet" href="plugins/jquery-steps/jquery.steps.css"> -->
        <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css">
        <link href="assets/css/icons.css" rel="stylesheet" type="text/css">
        <link href="assets/css/style.css" rel="stylesheet" type="text/css">
    </head>
    <body>
        <!-- Navigation Bar-->
        <?php include('includes/metas.php'); ?>
        
     <!-- page wrapper start -->
        <div class="container">
            <div class="container-fluid">
                <div class="page-title-box">
                    <div class="row align-items-center">
                        <div class="col-sm-12 mt-3">
                            <h1 class="page-title text-uppercase">Choose the appropriate payment information. </h1>
                            <div class="card">
                            <?php 
                               if(isset($_POST['desc']) && isset($_POST['amount']) && isset($_POST['ConfirmPayment'])){?>
                                <div class="card-header" style="background-color: #1f0844; color: #ffffff">
                                   <h4> Please Confirm your Payment information </h4>
                                </div>
                                <div class="card-body">
                                    <?php 
                                    //  print_r($trans_id); exit;
                                    $transid = $trID;  // $_SESSION['transid'];
                                    $email = $_SESSION['email'];
                                   // print_r($_SESSION); exit;
                                    //parameters to send..
                                    $amount = $_POST['amount'];
                                    $terminalId = '7007139570';
								  // $terminalId = '0000000001'; //demo terminalId
                                    $transId = $transid;
                                    $responseurl = 'http://pgschool.elizadeuniversity.edu.ng/response.php'; 
                                    //pgschool.elizadeuniversity.edu.ng/response.php
								  // $secret_key = 'DEMO_KEY';
                                    $secret_key = 'VoTpB1irsZDjHcmb'; // live key
                                    $str1=$amount.$terminalId.$transId.$responseurl.$secret_key;
                                    $checksum=md5($str1);  //if possible will change the encryption..
								   //https://www.etranzactng.net/webconnect/v3/caller.jsp  live apiEndpoint...
                                    ?>
                                    <form method="POST" action="https://www.etranzactng.net/webconnect/v3/caller.jsp">
                                        <input type='hidden' name='TERMINAL_ID' value="<?php echo $terminalId ?>">
                                        <input type='hidden' name = 'TRANSACTION_ID' value="<?php echo $transId ?>">
                                        <input type='hidden' name = 'EMAIL' value='<?php echo $email; ?>'>
                                        <input type='hidden' name = 'CURRENCY_CODE' value='NGN'>
                                        <input type='hidden' name = 'RESPONSE_URL' 
											   value='http://pgschool.elizadeuniversity.edu.ng/response.php'>
                                        <input type='hidden' name = 'CHECKSUM' value="<?php echo $checksum ?>">
                                        <input type='hidden' name = 'LOGO_URL' value='http://www.mywebsite.com/receipt.php/mfmlogo.jpg'>
                                        <div class="form-group">
                                            <label for="description">Payment Description</label>
                                            <input type="text" class="form-control" name="DESCRIPTION" value="<?php echo $_POST['desc'] ?>" readonly>
                                        </div>
                                        <div class="form-group">
                                            <label for="description">Amount</label>
                                            <input type="text" class="form-control" name="AMOUNT" value="<?php echo $amount; ?>" readonly>
                                        </div>  
                                        <div class="form-group">
                                            <a href="applicantpayment.php" type="submit" class="btn btn-outline-primary ml-2 mt-1">
                                                <i class="fa fa-arrow-left"></i> Back</a>
                                            <button type="submit" class="btn btn-outline-primary mt-1">Proceed to Payment <i class="fa fa-arrow-right"></i></button>  
                                        </div>
                                    </form>
                                </div>  
                                <?php } else{ ?>
                                <div class="card-header">
                                   <h4> Application Payment </h4>
                                </div>
                                <div class="card-body">
                                    <form method="POST" action="#">
                                        <div class="form-group">
                                            <label for="description">Payment Description</label>
                                            <select name="desc" id="desc" class="form-control" onchange="myfunc()" required>
                                                <option value="" disabled selected>select item</option>
                                                <?php 
                                                   while($result = $payments->fetch_assoc()){ ?>
                                                       <option value="<?php echo $result['description']; ?>"><?php echo $result['description']; ?></option>
                                                <?php }?>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="description">Amount</label>
                                            <input type="text" name="amount" class="form-control" id="amount" readonly/>
                                        </div>  
                                        <div class="form-group">
                                            <button type="submit" name="ConfirmPayment" class="btn btn-outline-primary">Submit</button>
                                        </div>
                                    </form>
                                </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>    
            </div>
            <!-- end container-fluid -->

        </div>
        <!-- page wrapper end -->

        <!-- Footer -->
        <?php include('includes/footer.php'); ?>
        <!-- End Footer -->
    

        <!-- jQuery  -->
        <script src="assets/js/jquery.min.js"></script>
        <script src="assets/js/bootstrap.bundle.min.js"></script>
        <script src="assets/js/jquery.slimscroll.js"></script>
        <script src="assets/js/waves.min.js"></script>

        <!-- form wizard -->
        <script src="plugins/jquery-steps/jquery.steps.min.js"></script>

        <!-- App js -->
        <script src="assets/js/app.js"></script>

        <?php include('includes/fader.php'); ?>
        <script>
            function myfunc(){
                let desc = $("#desc").val();  //note that value is used for number and val for all data types..
                $.post("selectamount.php", {desc: desc}, function(data, status){
                	$("#amount").val(data);
                });
            }
        </script>
        <script>
            $(function ()
            {
                $("#form-horizontal").steps({
                    headerTag: "h3",
                    bodyTag: "fieldset",
                    transitionEffect: "slide"
                });
            });
        </script>
        
    </body>

</html>