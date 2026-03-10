<?php //error_reporting(0);
    session_start(); ob_start();
    require_once("includes/connection.php");  
    require_once("includes/class.php");
?>
<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
        <title>Elizade Postgraduate Login</title>
        <meta content="Admin Dashboard" name="description" />
        <meta content="Themesbrand" name="author" />
        <link rel="shortcut icon" href="assets/images/elizlogo.jpg">

        <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css">
        <link href="assets/css/icons.css" rel="stylesheet" type="text/css">
        <link href="assets/css/style.css" rel="stylesheet" type="text/css">
    </head>

    <body class="pb-0">

        
        <?php 
        if(isset($report)){$pro->Alert();}
        elseif(isset($_SESSION['report2'])){ 
            echo '<div class="alert alert-danger alert-dismissible" style="position:fixed; top:10px; right:10px; z-index:100000">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <i class="icon fa fa-check"></i>  &nbsp;&nbsp;<b>' . $_SESSION['report2'] . '</b>&nbsp;&nbsp;&nbsp;&nbsp;
              </div>';
              unset($_SESSION['report2']);
              }
          ?>
        <div class="wrapper-page">
            <div class="card overflow-hidden account-card mx-3 shadow-lg">
                <div class="p-4 text-white text-center position-relative" 
                style="background-color: #191970">
                    <h4 class="font-20 m-b-5">Welcome Back !</h4>
                    <p class="text-white-50 mb-4">Access Postgraduate Application</p>
                    <a href="index.php" class="logo logo-admin"><img src="assets/images/elizlogo.jpg" height="24" alt="logo"></a>
                </div>
                <div class="account-card-content"> 
                    <form method="POST" class="form-horizontal m-t-30">
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Enter email address" required>
                        </div>

                        <div class="form-group">
                            <label for="pwd">Password</label>
                            <input type="password" class="form-control" id="pwd" name="pwd" placeholder="Enter password" required>
                        </div>

                        <div class="form-group row m-t-20">
                            <div class="col-sm-12">
                                <button class="btn text-white btn-block w-md waves-effect waves-light" type="submit"  name="LoginUser" style="background-color: #191970">LOGIN</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="m-t-40 text-center">
                <p>Don't have an account ? <a href="register.php" class="font-500 text-primary"> Signup now </a> </p>
                <p>© <?php echo date('Y'); ?> Elizade University. Poweredy by <i class="mdi mdi-heart text-danger"></i> ICT Unit Elizade University</p>
            </div>

        </div>
        <!-- end wrapper-page -->
        

        <div id="myModal" class="modal fade mt-5">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title text-uppercase">Application Guide</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <h4>Welcome, kindly follow the steps below:</h4>
                        <div class="card-text">
                            <p><b>Step 1: </b>Click sign up below to create an account if you have not done so.</p>
                            <p><b>Step 2: </b>If you have an account already, Login with your username
                               and password and make the required application
                               form payment online if you have not done so.</p>
                            <p><b>Step 3: </b>Complete the application form and submit as appropriate.</p>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
        <!-- jQuery  -->
        <script src="assets/js/jquery.min.js"></script>
        <script src="assets/js/bootstrap.bundle.min.js"></script>
        <script src="assets/js/jquery.slimscroll.js"></script>
        <script src="assets/js/waves.min.js"></script>

        <!-- App js -->
        <script src="assets/js/app.js"></script>
        <?php include('includes/fader.php'); ?>
        <script>
            $(document).ready(function(){
                $("#myModal").modal('show');
            });
        </script>

    </body>

</html>