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
        <title>Elizade - Downloads</title>
        <meta content="Admin Dashboard" name="description" />
        <meta content="Themesbrand" name="author" />
        <link rel="shortcut icn" href="assets/images/elizlogo.jpg">
        <!--Jquery steps CSS -->
        <link rel="stylesheet" href="plugins/jquery-steps/jquery.steps.css">
        <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css">
        <link href="assets/css/icons.css" rel="stylesheet" type="text/css">
        <link href="assets/css/style.css" rel="stylesheet" type="text/css">
    </head>
    <body>
        <!-- Navigation Bar-->
        <?php include('includes/metas.php'); ?>

        <!-- page wrapper start  <a href="downloads/Refree.pdf" class="btn btn-outline-primary" download="Refreeform"> Download</a> -->
        <!-- <div class="ex-pages"> -->
            <div class="content-center mt-3">
                <div class="content-desc-center">
                    <div class="container">
                        <div class="card mo-mt-2">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-lg-4 offset-lg-1">
                                        <div class="ex-page-content">
                                            <h3 class="text-dark">Download </h3>
                                            <h4 class="mb-4">Referee Form and Transcript Label</h4>
                                            <p class="mb-5">Kindly download and print a copy each of the referee form for your three referees. Ask your referees to complete
                                             the referee form and return directly by hand to the Secretary, College of Postgraduate Studies, Elizade University, Ilara-Mokin,
                                              Ondo State Nigeria not later than the closing date.
                                            </p>
                                            <a class="btn btn-primary mb-5 mt-1 waves-effect waves-light" a href="downloads/Referee.pdf" download>
                                            <i class="fa fa-download"></i> Referee Form</a>
                                            <a class="btn btn-primary mb-5 mt-1 waves-effect waves-light" a href="downloads/transcript.pdf" download>
                                            <i class="fa fa-download"></i> Transcript Label</a>

                                            <p class="mb-5">Kindly download and read the Information to Applicants for Higher Degree Programme</p>
                                            <a class="btn btn-success mb-5 mt-1 waves-effect waves-light" a href="downloads/postgradruate.pdf" download>
                                            <i class="fa fa-download"></i> General Guideline</a>
                                        </div>
                            
                                    </div>
                                    <div class="col-lg-5 offset-lg-1">
                                        <img src="assets/images/maintenance.png" alt="" class="img-fluid mx-auto d-block">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end card -->
                    </div>
                    <!-- end container -->
                </div>
            </div>
        <!-- </div> -->
        <!-- page wrapper end -->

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