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
        <title>Elizade-Register</title>
        <meta content="Admin Dashboard" name="description" />
        <meta content="Themesbrand" name="author" />
        <link rel="shortcut icon" href="assets/images/elizlogo.jpg">

        <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css">
        <link href="assets/css/icons.css" rel="stylesheet" type="text/css">
        <link href="assets/css/style.css" rel="stylesheet" type="text/css">
    </head>

    <body class="pb-0">

        
       <?php if(isset($report)){ echo $pro->Alert(); } ?>
        <div class="wrapper-page">

            <div class="card overflow-hidden account-card  shadow-lg">
                
                <div class="p-4 text-white text-center position-relative" 
                style="background-color: #191970">
                    <h4 class="font-20 m-b-5">Registration</h4>
                    <p class="text-white-50 mb-4">Access Postgraduate Appplication</p>
                    <a href="index.html" class="logo logo-admin"><img src="assets/images/elizlogo.jpg" height="24" alt="logo"></a>
                </div>
                <div class="account-card-content"> 
                    <form method="POST" class="form-horizontal m-t-30">
                        <div class="form-group">
                            <label for="surname">Surname</label>
                            <input type="text" class="form-control" id="surname" name="surname" placeholder="Enter your surname"  value="<?php if(isset($_SESSION['surname'])) {echo $_SESSION['surname']; } unset($_SESSION['surname']);  ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="firstname">Firstname</label>
                            <input type="firstname" class="form-control" id="firstname" name="firstname" placeholder="Enter your firstname"  value="<?php if(isset($_SESSION['firstname'])) {echo $_SESSION['firstname']; } unset($_SESSION['firstname']);  ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="number" class="form-control" id="phone" name="phone"  minlength="11" maxlength="14"
                            placeholder="Enter your Phone number"  value="<?php if(isset($_SESSION['phone'])) {echo $_SESSION['phone']; } unset($_SESSION['phone']);  ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Enter email address"  value="<?php if(isset($_SESSION['email'])) {echo $_SESSION['email']; } unset($_SESSION['email']);  ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="pwd">Password</label>
                            <input type="password" class="form-control" id="pwd" name="pwd" placeholder="Enter password" required>
                        </div>
                        <div class="form-group">
                            <label for="cpassword">Confirm Password</label>
                            <input type="password" class="form-control" id="cpassword" name="cpassword" placeholder="Enter password" required>
                        </div>

                        <div class="form-group row m-t-20">
                            <div class="col-sm-12">
                                <button class="btn text-white btn-block w-md waves-effect waves-light" type="submit"  name="RegisterUser" style="background-color: #191970">REGISTER</button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>

            <div class="m-t-40 text-center">
                <p>Already have an account ? <a href="login.php" class="font-500 text-primary"> Login here </a> </p>
                <p>© <?php echo date('Y'); ?> Elizade University. Poweredy by <i class="mdi mdi-heart text-danger"></i> ICT Unit Elizade University</p>
            </div>

        </div>
        <!-- end wrapper-page -->

        <!-- jQuery  -->
        <script src="assets/js/jquery.min.js"></script>
        <script src="assets/js/bootstrap.bundle.min.js"></script>
        <script src="assets/js/jquery.slimscroll.js"></script>
        <script src="assets/js/waves.min.js"></script>

        <!-- App js -->
        <script src="assets/js/app.js"></script>
        <?php include('includes/fader.php'); ?>

    </body>

</html>