<?php //error_reporting(0);
    session_start(); ob_start();
    require_once("includes/connection.php");  
    require_once("includes/class.php");
    require_once("includes/accesslevel.php");
     
    //LIMIT 100

    $result =$db->query("SELECT * FROM user ORDER BY sn DESC"); 
	if(isset($_POST['q'])){
		$s = $_POST['q'];
		$fit = $_POST['filter'];
		$sql = "SELECT * FROM user WHERE $fit LIKE '%$s%'";
	  $result = $db->query($sql); 
	$report = mysqli_num_rows($result) == 0 ? 'No result found' : 'Result found for '.$s ;
  }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
        <title>Ongoing Applications</title>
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

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> <!-- Include SweetAlert -->
     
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
                                <div class="col-sm-6"><h4 class="page-title">
                                  <i class="fa fa-users fa-1x" aria-hidden="true"></i> ALL APPLICANT</h4></div>
                            </div>
                        </div>
                        <!-- end row -->

                        <div class="row mb-4">
                            <div class="col-12">
                                <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
                                    <div class="row">
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <select class="form-control p-2" name="filter" required>
                                                    <option value="">Filter by</option>
                                                    <option value="surname">surname</option>
                                                    <option value="firstname">Firstname</option>
                                                    <option value="lastname">Lastname</option>
                                                    <option value="email">Email</option>
                                                    <option value="phone">Phone Number</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-10">
                                        <div class="input-group mb-3">
                                                <input type="text" class="form-control" name="q" placeholder="Search ..." 
                                                required>
                                                <div class="input-group-append">
                                                    <button class="btn btn-success" name="submit" type="submit"><i class="fa fa-search fa-sm"></i></button>
                                                </div>
                                            </div>
                                        </div>              
                                    </div>
                                </form>
                                <table id="datatable" class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                    <thead>
                                        <tr>
                                            <th>S/N</th>
                                            <th>Surname</th>
                                            <th>Firstname</th>
                                            <th>Email</th>
                                            <th>Type</th>
                                            <th>Amount Paid</th>
                                            <th>Phone Number</th>
											<th>Date</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                            <th>Payment</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i=0;
                                        while($row = $result->fetch_assoc()){ $i++;  ?>
                                        <tr style="display: <?php echo $row['role'] == 1 ? 'none' : 'show' ?>">
            
                                            <td><?php echo $i ?></td>
                                            <td><?php echo $row['surname'] ?></td>
                                            <td><?php echo $row['firstname'] ?></td>
                                            <td><?php echo $row['email'] ?></td>
                                            <td><?php echo $pro->getProg($row['id']); ?></td>
                                            <td>₦<?php echo $pro->calculateAmount($row['id']) ;  ?>
                                            </td>
                                            <td><?php echo $row['phone'] ?></td>
											<td><?php echo date('jS M, Y', $row['created']); ?></td>
                                            <td><?php $val = $pro->getStatus($row['id']); 
                                                echo ($val == TRUE) ? '<span class="text" style="color: green">
                                                Application Completed</div>'
                                                : '<span class="text" style="color: red">
                                                Ongoing</div>'
                                            ?></td>
                                            <td>
                                              <a href="viewinformation2.php?applicantid=<?php echo $row['id']; ?>" 
                                              class="btn btn-primary btn-sm">View Details</a>
                        
                                            </td>
                                            <td>
                                            <?php
                                            $val = $pro->payStatus($row['id']);
                                            if ($val == FALSE) {
                                                ?>
                                                <a href="makepayment.php?applicantid=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">Make Payment</a>
                                                <?php
                                            }else {
                                                ?>
                                                <span class="text" style="color: green">Succesfull</span>
                                                <?php
                                            }
                                            ?>
                                            </td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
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
         <!-- <div class="card">
                <div class="card-header text-white" style="background-color: #5b626b !important;">
                        <h5><i class="fa fa-users fa-1x" 
                        aria-hidden="true"></i> ALL APPLICANT</h5>
                    </div>   
                <div class="card-body">
                    
                </div>
            </div> -->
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
        
        <script src="plugins/jquery-steps/jquery.steps.min.js"></script>

        <!-- App js -->
        <script src="adstyles/assets/js/app.js"></script>
        <?php include('includes/fader.php'); ?>

    </body>

    <script>
        $(document).ready(function(){
        
            session_start(); // Start the session

            // Check if there is a report message in the session
            if (isset($_SESSION['report']) && isset($_SESSION['report_type'])) {
                $report = $_SESSION['report'];
                $reportType = $_SESSION['report_type'];

                // Unset the session variables after using them
                unset($_SESSION['report']);
                unset($_SESSION['report_type']);
                
                Swal.fire({
                    title:  $reportType == 'success' ? 'Success' : 'Error';
                    text: $report;
                    icon: $reportType;
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Redirect to another page
                        window.location.href = $reportType == 'success' ? 'another_page.php' : 'same_page.php';
                    }
                });
                
            }
            
        });
    </script>

</html>

