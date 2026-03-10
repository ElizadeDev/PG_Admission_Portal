<?php //error_reporting(0);
    session_start(); ob_start();
    require_once("includes/connection.php");  
    require_once("includes/class.php");
    $id = $_SESSION['user_id'];
    $row = $pro->retainData('user', 'id', $id); //print json_encode($row); exit;  return data from user tb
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
        <link rel="stylesheet" href="plugins/jquery-steps/jquery.steps.css">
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
                        <div class="col-sm-12">
                            <div class="card shadow-lg">
                                <div class="card-body">
                                     <h3 class="text-success">Congratulations !!! Your Application has been submitted Successfully 
                                        Please Await further Instruction. <small>Thanks</small> 
                                    </h3>
                                </div>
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