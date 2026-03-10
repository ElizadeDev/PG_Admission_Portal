<?php //error_reporting(0);
    session_start(); ob_start();
    require_once("includes/connection.php");  
    require_once("includes/class.php");
    require_once("includes/accesslevel.php");
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
        <title>Elizade University Admin</title>
        <meta content="Admin Dashboard" name="description" />
        <meta content="Themesbrand" name="author" />
        <link rel="shortcut icon" href="assets/images/elizlogo.jpg">

        <!-- DataTables -->
        <link href="plugins/datatables/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
        <link href="plugins/datatables/buttons.bootstrap4.min.css" rel="stylesheet" type="text/css" />
        <!-- Responsive datatable examples -->
        <link href="plugins/datatables/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css" />
       
        <link href="adstyles/assets/css/bootstrap.min.css" rel="stylesheet" type="text/css">
        <link href="adstyles/assets/css/metismenu.min.css" rel="stylesheet" type="text/css">
        <link href="adstyles/assets/css/icons.css" rel="stylesheet" type="text/css">
        <link href="adstyles/assets/css/style.css" rel="stylesheet" type="text/css">
     
    </head>

    <body>

        <!-- Begin page -->
        <div id="wrapper">
            <?php include('includes/admin-nav.php'); ?>
            <!-- ============================================================== -->
            <!-- Start right Content here -->
            <!-- ============================================================== -->
            <div class="content-page">
                <!-- Start content -->
                <div class="content">
                    <div class="container-fluid">
                        <div class="page-title-box">
                            <div class="row align-items-center">
                                <div class="col-sm-6"><h4 class="page-title">DASHBOARD SUMMARY </h4></div>
                            </div>
                        </div>
                        <!-- end row -->

                        <div class="row">
                            <div class="col-xl-3 col-md-6">
                                <div class="card mini-stat bg-primary text-white">
                                    <div class="card-body">
                                        <div class="mb-4">
                                            <div class="float-left mini-stat-img mr-4">
                                                <img src="assets/images/services-icon/01.png" alt="" >
                                            </div>
                                            <h5 class="font-16 text-uppercase mt-0 text-white-50">Ongoing Applications</h5>
                                            <h4 class="font-500"><?php echo $pro->countApplicant() - 1; ?></h4>
                                            <!-- <div class="mini-stat-label bg-success">
                                                <p class="mb-0"><?//php echo $pro->countApplicant(); ?></p>
                                            </div> -->
                                        </div>
                                        <div class="pt-2">
                                            <div class="float-right">
                                                <a href="#" class="text-white-50"></a>
                                            </div>
        
                                            <p class="text-white-50 mb-0">All applicant</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
							
                            <div class="col-xl-3 col-md-6">
                                <div class="card mini-stat bg-primary text-white">
                                    <div class="card-body">
                                        <div class="mb-4">
                                            <div class="float-left mini-stat-img mr-4">
                                                <img src="assets/images/services-icon/04.png" alt="" >
                                            </div>
                                            <h5 class="font-16 text-uppercase mt-0 text-white-50">Completed Applications</h5>
                                            <h4 class="font-500"><?php echo $pro->countCompleted(); ?></h4>
                                            <!-- <div class="mini-stat-label bg-warning">
                                                <p class="mb-0">0</p>
                                            </div> -->
                                        </div>
                                        <div class="pt-2">
                                            <div class="float-right">
                                                <a href="#" class="text-white-50"></a>
                                            </div>
        
                                            <p class="text-white-50 mb-0">All completed applications</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="card mini-stat bg-primary text-white">
                                    <div class="card-body">
                                        <div class="mb-4">
                                            <div class="float-left mini-stat-img mr-4">
                                                <img src="assets/images/services-icon/02.png" alt="" >
                                            </div>
                                            <h5 class="font-16 text-uppercase mt-0 text-white-50">TOTAL PAYMENT </h5>
                                            <h4 class="font-500"><?php echo $pro->totalAmount(); ?>  </h4>
                                            <!-- <div class="mini-stat-label bg-danger">
                                                <p class="mb-0"><?//php echo $pro->totalAmount(); ?>  </p>
                                            </div> -->
                                        </div>
                                        <div class="pt-2">
                                            <div class="float-right">
                                                <a href="#" class="text-white-50"></a>
                                            </div>
        
                                            <p class="text-white-50 mb-0">Total payments</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="card mini-stat bg-primary text-white">
                                    <div class="card-body">
                                        <div class="mb-4">
                                            <div class="float-left mini-stat-img mr-4">
                                                <img src="assets/images/services-icon/03.png" alt="" >
                                            </div>
                                            <h5 class="font-16 text-uppercase mt-0 text-white-50">PGD</h5>
                                            <h4 class="font-500"><?php echo $pro->countPgd(); ?> </h4>
                                            <!-- <div class="mini-stat-label bg-info">
                                                <p class="mb-0"><?//php echo $pro->countPgd(); ?></p>
                                            </div> -->
                                        </div>
                                        <div class="pt-2">
                                            <div class="float-right">
                                                <a href="#" class="text-white-50"></a>
                                            </div>
        
                                            <p class="text-white-50 mb-0">All pgd </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="card mini-stat bg-primary text-white">
                                    <div class="card-body">
                                        <div class="mb-4">
                                            <div class="float-left mini-stat-img mr-4">
                                                <img src="assets/images/services-icon/03.png" alt="" >
                                            </div>
                                            <h5 class="font-16 text-uppercase mt-0 text-white-50">MASTERS</h5>
                                            <h4 class="font-500"><?php echo $pro->countMasters(); ?></h4>
                                            <!-- <div class="mini-stat-label bg-info">
                                                <p class="mb-0"><?//php echo $pro->countMasters(); ?></p>
                                            </div> -->
                                        </div>
                                        <div class="pt-2">
                                            <div class="float-right">
                                                <a href="#" class="text-white-50"></a>
                                            </div>
        
                                            <p class="text-white-50 mb-0">All masters </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="card mini-stat bg-primary text-white">
                                    <div class="card-body">
                                        <div class="mb-4">
                                            <div class="float-left mini-stat-img mr-4">
                                                <img src="assets/images/services-icon/03.png" alt="" >
                                            </div>
                                            <h5 class="font-16 text-uppercase mt-0 text-white-50">M.PHIL</h5>
                                            <h4 class="font-500"><?php echo $pro->countMphil(); ?> </h4>
                                            <!-- <div class="mini-stat-label bg-info">
                                                <p class="mb-0"> <?//php echo $pro->countMphil(); ?></p>
                                            </div> -->
                                        </div>
                                        <div class="pt-2">
                                            <div class="float-right">
                                                <a href="#" class="text-white-50"></a>
                                            </div>
        
                                            <p class="text-white-50 mb-0">All M.phil </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="card mini-stat bg-primary text-white">
                                    <div class="card-body">
                                        <div class="mb-4">
                                            <div class="float-left mini-stat-img mr-4">
                                                <img src="assets/images/services-icon/04.png" alt="" >
                                            </div>
                                            <h5 class="font-16 text-uppercase mt-0 text-white-50">PHD</h5>
                                            <h4 class="font-500"><?php echo $pro->countPhd(); ?> </h4>
                                            <!-- <div class="mini-stat-label bg-warning">
                                                <p class="mb-0"><?//php echo $pro->countPhd(); ?></p>
                                            </div> -->
                                        </div>
                                        <div class="pt-2">
                                            <div class="float-right">
                                                <a href="#" class="text-white-50"></a>
                                            </div>
        
                                            <p class="text-white-50 mb-0">All phd applicant</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                           
                        </div>
                        <!-- end row -->
						
                    </div>
                    <!-- container-fluid -->
                </div>
                <!-- content -->
                <footer class="footer">
                    <p>© <?php echo date('Y'); ?> Elizade University. Poweredy by 
                       <i class="mdi mdi-heart text-danger"></i> ICT Unit Elizade University
                    </p>
                </footer>

            </div>

            <!-- ============================================================== -->
            <!-- End Right content here -->
            <!-- ============================================================== -->

        </div>
        <!-- END wrapper -->

        <!-- jQuery  -->
        <script src="adstyles/assets/js/jquery.min.js"></script>
        <script src="adstyles/assets/js/bootstrap.bundle.min.js"></script>
        <script src="adstyles/assets/js/metisMenu.min.js"></script>
        <script src="adstyles/assets/js/jquery.slimscroll.js"></script>
        <script src="adstyles/assets/js/waves.min.js"></script>

        <!-- Required datatable js -->
        <script src="plugins/datatables/jquery.dataTables.min.js"></script>
        <script src="plugins/datatables/dataTables.bootstrap4.min.js"></script>
        <!-- Buttons examples -->
        <script src="plugins/datatables/dataTables.buttons.min.js"></script>
        <script src="plugins/datatables/buttons.bootstrap4.min.js"></script>
        <script src="plugins/datatables/jszip.min.js"></script>
        <script src="plugins/datatables/pdfmake.min.js"></script>
        <script src="plugins/datatables/vfs_fonts.js"></script>
        <script src="plugins/datatables/buttons.html5.min.js"></script>
        <script src="plugins/datatables/buttons.print.min.js"></script>
        <script src="plugins/datatables/buttons.colVis.min.js"></script>
        <!-- Responsive examples -->
        <script src="plugins/datatables/dataTables.responsive.min.js"></script>
        <script src="plugins/datatables/responsive.bootstrap4.min.js"></script>

        <!-- Datatable init js -->
        <script src="adstyles/assets/pages/datatables.init.js"></script>        

        <!-- App js -->
        <script src="adstyles/assets/js/app.js"></script>
        <?php include('includes/fader.php'); ?>

    </body>

</html>