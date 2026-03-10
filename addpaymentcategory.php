<?php //error_reporting(0);
    session_start(); ob_start();
    require_once("includes/connection.php");  
    require_once("includes/class.php");
    require_once("includes/accesslevel.php");
     
    //LIMIT 100
    $result =$db->query("SELECT * FROM progpayment"); 
	
  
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
                                <div class="col-sm-6"><h4 class="page-title">EU-APPLICANT PORTAL</h4></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <table id="datatable" class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                    <thead>
                                        <tr>
                                            <th>S/N</th>
                                            <th>Payment Name</th>
                                            <th>Amount</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i=0;
                                        while($row = $result->fetch_assoc()){ $i++;  ?>
                                        <tr>
                                            <td><?php echo $i ?></td>
                                            <td><?php echo $row['description'] ?></td>
                                            <td>₦<?php echo $row['amount'] ?></td>
                                            <td>
                                                <form method="post">
                                                    <button class="btn-sm btn-danger" name="DeletePay" 
                                                        value="<?php echo $row['sn']; ?>">
                                                        Delete
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                                <button type="button" class="btn btn-outline-primary mt-1" 
                                    data-toggle="modal" data-target="#myModalPay">
                                    <i class="fa fa-plus"></i> Add More Payment Category
                                </button>
                                <!----Start Modal Class --->
                                <form method="POST">
                                    <div class="modal" id="myModalPay">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <!-- Modal Header -->
                                                <div class="modal-header">
                                                <h4 class="modal-title">Add Payment Details</h4>
                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                </div>
                                                <!-- Modal body -->
                                                <div class="modal-body">
                                                    <div class="form-group">
                                                        <label for="desc">Payment Description</label>
                                                        <input type="text" name="desc" id="desc" class="form-control" placeholder="specify payment name" required="" />
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="amount">Amount</label>
                                                        <input type="number" name="amount" id="amount" class="form-control" placeholder="specify the amount" required="" />
                                                    </div>
                                                    <button type="sumbit" class="btn btn-outline-primary" name="AddPayment">
                                                    <i class="fa fa-plus"></i> Add Payment</button>  
                                                    <button type="button" class="btn btn-outline-danger ml-1" data-dismiss="modal">Cancel</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                             
                            </div>
                        </div> <!-- end row -->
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