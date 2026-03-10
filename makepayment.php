<?php //error_reporting(0);
session_start();
ob_start();
require_once ("includes/connection.php");
require_once ("includes/class.php");
require_once ("includes/accesslevel.php");

$id = $_GET['applicantid'];
$row = $pro->retainData('user', 'id', $id); //print json_encode($row); exit;  return data from user tb
$row2 = $pro->retainData('payment', 'id', $id);  //print json_encode($row2); exit; return data from payment tb

$education = $db->query("SELECT * FROM education WHERE id='$id'");
$nysc = $db->query("SELECT * FROM nysc WHERE id='$id'");
$work = $db->query("SELECT * FROM work WHERE id='$id'");

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>Elizade - Admin Make Payment</title>
    <meta content="Admin Dashboard" name="description" />
    <meta content="Themesbrand" name="author" />
    <link rel="shortcut icon" href="assets/images/elizlogo.jpg">
    <!--Jquery steps CSS -->
    <link rel="stylesheet" href="plugins/jquery-steps/jquery.steps.css">

    <link href="adstyles/assets/css/bootstrap.min.css" rel="stylesheet" type="text/css">
    <link href="adstyles/assets/css/metismenu.min.css" rel="stylesheet" type="text/css">
    <link href="adstyles/assets/css/icons.css" rel="stylesheet" type="text/css">
    <link href="adstyles/assets/css/style.css" rel="stylesheet" type="text/css">
     
</head>

<body>

    <!-- Navigation Bar-->
    <?//php include('includes/metas.php'); ?>
    <!-- page wrapper start -->
    <div id="wrapper">
        <?php include ('includes/admin-nav.php'); ?>
        <div class="content-page">
            <!-- Start content -->
            <div class="content">
                <div class="container mb-5 mt-2">
                    <div class="container-fluid">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="card-header" style="background-color: #1f0844">
                                            <h6 class="text-uppercase text-white">ADMIN - Make Payment </h6>
                                        </div><br />

                                        <div class="tab-pane container" id="payment">
                                            <form method="POST" enctype="multipart/form-data">
                                                <!-- <div class="row mt-2"> -->
                                                <input type="text" class="form-control" id="" name="id"
                                                    value="<?php echo ($row['id'] != '') ? $row['id'] : 'none'; ?>" hidden>
                                                <div class="col-md-4 mt-1 mb-1">
                                                    <div class="form-group">
                                                        <label for="">Full Name<span id=""></span></label>
                                                        <input type="text" class="form-control text-uppercase" id=""
                                                            value="<?php
                                                            $fullname = ($row['surname'] != '' ? $row['surname'] : 'none') . '  ' .
                                                                ($row['firstname'] != '' ? $row['firstname'] : 'none');
                                                            echo $fullname;
                                                            ?>" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 mt-1 mb-1">
                                                    <div class="form-group">
                                                        <label for="">Phone Number<span id=""></span></label>
                                                        <input type="text" class="form-control text-uppercase" id=""
                                                            value="<?php echo ($row['phone'] != '') ? $row['phone'] : 'none'; ?>"
                                                            readonly>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 mt-1 mb-1">
                                                    <div class="form-group">
                                                        <label for="">Email<span id=""></span></label>
                                                        <input type="text" class="form-control" id=""name="email"
                                                            value="<?php echo ($row['email'] != '') ? $row['email'] : 'none'; ?>"
                                                            readonly>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 mt-1 mb-1">
                                                    <div class="form-group">
                                                        <label for="trans_id">Transaction Id</label>
                                                        <input type="text" class="form-control" name="trans_id"
                                                            id="trans_id"
                                                            value=""
                                                            readonly>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 mt-1 mb-1">
                                                    <div class="form-group">
                                                        <label for="amount">Application Fee Amount</label>
                                                        <input type="text" class="form-control" id="amount"name="amount"
                                                            value="10000" readonly>
                                                    </div>
                                                </div>
                                                <!-- </div> -->
                                                <div class="submitsection">
                                                    <button type="submit" class="btn btn-primary ml-3 mt-1 mb-3"
                                                        name="MakePayment"> CLICK TO ADD PAYMENT
                                                    </button>
                                                </div>

                                            </form>
                                        </div>


                                    </div>
                                </div>
                                <br /><br />

                                <a href="<?php echo $row['status'] == 1 ? 'completed-applications.php' : 'allapplicant.php' ?>"
                                    class="btn btn-info" id="back"><i class="fa fa-arrow-left"></i> Go Back
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <footer class="footer">
                    <p>© <?php echo date('Y'); ?> Elizade University. Poweredy by 
                       <i class="mdi mdi-heart text-danger"></i> ICT Unit Elizade University
                    </p>
            </footer>

        </div>
    </div>

    <!-- jQuery  -->
    <script src="adstyles/assets/js/jquery.min.js"></script>
        <script src="adstyles/assets/js/bootstrap.bundle.min.js"></script>
        <script src="adstyles/assets/js/metisMenu.min.js"></script>
        <script src="adstyles/assets/js/jquery.slimscroll.js"></script>
        <script src="adstyles/assets/js/waves.min.js"></script>
    <!-- form wizard -->
    <script src="plugins/jquery-steps/jquery.steps.min.js"></script>

    <!-- App js -->
    <script src="adstyles/assets/js/app.js"></script>
    <script src="assets/js/app.js"></script>
    <?php include ('includes/fader.php'); ?>

    <script>
        $(function () {
            $("#form-horizontal").steps({
                headerTag: "h3",
                bodyTag: "fieldset",
                transitionEffect: "slide"
            });
        });
    </script>

    <script>
        window.onload = function () {
            var transIdField = document.getElementById('trans_id');
                transIdField.value = generateTransactionId();
        };
		function generateTransactionId() {
            var timestamp = new Date().getTime().toString().substr(-7); // Last 7 digits of the timestamp
            var randomString = Math.floor(Math.random() * 100000000).toString().padStart(4, '0'); // 4-digit random number
            var trand_id = timestamp + randomString;
            return trand_id;
        }

    </script>


</body>

</html>