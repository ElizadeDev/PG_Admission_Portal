<?php //error_reporting(0);
    session_start(); ob_start();
    require_once("includes/connection.php");  
    require_once("includes/class.php");

    
    $id = $_SESSION['user_id'];
    $row = $pro->retainData('user', 'id', $id); 
    $row2 = $pro->retainData('contact', 'id', $id);  
    $row3 = $pro->retainData('study', 'id', $id); 
    $row4 = $pro->retainData('relation', 'id', $id);
    $row7 = $pro->retainData('referees', 'id', $id);
    
    $education = $db->query("SELECT * FROM education WHERE id='$id'");
    $work = $db->query("SELECT * FROM work WHERE id='$id'");

?>
<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
        <title>Elizade - View Information</title>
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
        <div class="container mb-5">
            <div class="container-fluid">
                <div class="page-title-box">
                    <div class="row align-items-center">
                        <div class="col-sm-6">
                            <h1 class="page-title">Preview Added Information</h1>
                        </div>
                    </div>
                </div>
                <!-- end row -->
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <!-- <div class="col-sm-3">
                                <div class="card-text">
                                    <img class="img-thumbnail mr-5" style="width:145px; height: 145px; float:left" 
                                    src="<?php if(empty($row['photo'])){?> assets/images/dummy.png <?php }else{?>uploads/<?php echo $row['photo'] ?> <?php } ?>"
                                        alt="User profile picture">         
                                </div>
                            </div> -->
                            <div class="col-sm-12">
                                <div class="card-header" style="background-color: #1f0844"><h6 class="text-uppercase text-white">Personal Information </h6> </div>
                                <div class="row">
                                    <div class="col-sm-4"><h6 class="text-uppercase">Title </h6>
                                        <span class="text-uppercase">
                                        <?php echo ($row['title'] != '') ? $row['title'] : 'none' ;?></span><hr/>
                                    </div>
                                    <div class="col-sm-4"><h6 class="text-uppercase">Surname </h6>
                                        <span class="text-uppercase">
                                        <?php echo ($row['surname'] != '') ? $row['surname'] : 'none' ;?></span><hr/>
                                    </div>
                                    <div class="col-sm-4"><h6 class="text-uppercase">Firstname</h6>
                                        <span class="text-uppercase">
                                        <?php echo ($row['firstname'] != '') ? $row['firstname'] : 'none' ;?></span><hr/>
                                    </div>
                                    <div class="col-sm-4"><h6 class="text-uppercase">Middlename</h6>
                                        <span class="text-uppercase">
                                        <?php echo ($row['lastname'] != '') ? $row['lastname'] : 'none' ;?></span><hr/>
                                    </div>
                                    <div class="col-sm-4"><h6 class="text-uppercase">Marital </h6>
                                        <span class="text-uppercase"><?php echo ($row['marital'] != '') ? $row['marital'] : 'none' ;?></span><hr/>
                                    </div>
                                    <div class="col-sm-4"><h6 class="text-uppercase">Maiden</h6>
                                        <span class="text-uppercase">
                                        <?php echo ($row['maidename'] != '') ? $row['maidename'] : 'none' ;?></span><hr/>
                                    </div>
                                    <div class="col-sm-4"><h6 class="text-uppercase">Phone Number</h6>
                                        <span class="text-uppercase">
                                        <?php echo ($row['phone'] != '') ? $row['phone'] : 'none' ;?></span><hr/>
                                    </div>
                                    <div class="col-sm-4"><h6 class="text-uppercase">Gender </h6>
                                        <span class="text-uppercase">
                                        <?php if (($row['sex'] != '') && ($row['sex'] == 1)) {
                                            echo  'Male'; } elseif (($row['sex'] != '') && ($row['sex'] == 2)) {
                                                echo 'Female';
                                            }else {
                                                echo 'none';
                                            }
                                        ;?></span><hr/>
                                    </div>
                                    
                                    <div class="col-sm-4"><h6 class="text-uppercase">Nationality</h6>
                                        <span class="text-uppercase">
                                        <?php echo ($row['nationality'] != '') ? $row['nationality'] : 'none' ;?></span><hr/>
                                    </div>
                                    <div class="col-sm-4"><h6 class="text-uppercase">State</h6>
                                        <span class="text-uppercase"><?php echo ($row['state'] != '') ? $row['state'] : 'none' ;?></span><hr/>
                                    </div>
                                    <div class="col-sm-4"><h6 class="text-uppercase">Local Government </h6>
                                        <span class="text-uppercase"><?php echo ($row['lga'] != '') ? $row['lga'] : 'none' ;?></span><hr/>
                                    </div>
                                    <div class="col-sm-4"><h6 class="text-uppercase">City</h6>
                                        <span class="text-uppercase"><?php echo ($row['city'] != '') ? $row['city'] : 'none' ;?></span><hr/>
                                    </div>
                                    <div class="col-sm-4"><h6 class="text-uppercase">Religion</h6>
                                        <span class="text-uppercase"><?php echo ($row['religion'] != '') ? $row['religion'] : 'none' ;?></span><hr/>
                                    </div>
                                    <div class="col-sm-4"><h6 class="text-uppercase">Date of Birth </h6>
                                        <span class="text-uppercase"><?php echo ($row['dob'] != '') ? $row['dob'] : 'none' ;?></span><hr/>
                                    </div>
                                    <div class="col-sm-12"><h6 class="text-uppercase">Address</h6>
                                        <span class="text-uppercase">
                                        <?php echo ($row['address'] != '') ? $row['address'] : 'none' ;?></span><hr/>
                                    </div>
                                </div>
                                <!--=======END OF PERSONAL INFORMATION --============--->
                                <div class="card-header" style="background-color: #1f0844"><h6 class="text-uppercase text-white">Contact Information</h6></div>
                                <div class="row">
                                    <div class="col-sm-6"><h6 class="text-uppercase">Email Address </h6>
                                        <span class="text-uppercase">
                                        <?php echo ($row2['email'] != '') ? $row2['email'] : 'none' ;?></span><hr/>
                                    </div>
                                    <div class="col-sm-6"><h6 class="text-uppercase">Mobile Number </h6>
                                        <span class="text-uppercase">
                                        <?php echo ($row2['mobile'] != '') ? $row2['mobile'] : 'none' ;?></span><hr/>
                                    </div>
                                    <div class="col-sm-4"><h6 class="text-uppercase">Country</h6>
                                        <span class="text-uppercase">
                                        <?php echo ($row2['country'] != '') ? $row2['country'] : 'none' ;?></span><hr/>
                                    </div>
                                    <div class="col-sm-4"><h6 class="text-uppercase">State</h6>
                                        <span class="text-uppercase">
                                        <?php echo ($row2['state'] != '') ? $row2['state'] : 'none' ;?></span><hr/>
                                    </div>
                                    <div class="col-sm-4"><h6 class="text-uppercase">City </h6>
                                        <span class="text-uppercase">
                                        <?php echo ($row2['city'] != '') ? $row2['city'] : 'none' ;?></span><hr/>
                                    </div>
                                    <div class="col-sm-12"><h6 class="text-uppercase">Address</h6>
                                        <span class="text-uppercase">
                                        <?php echo ($row2['address'] != '') ? $row2['address'] : 'none' ;?></span><hr/>
                                    </div>
                                </div>
                                <!--=========END OF CONTACT INFORMATION =============-----=--->
                                <div class="card-header" style="background-color: #1f0844">
                                  <h6 class="text-uppercase text-white">Proposed Course of Study</h6></div>
                                <div class="row">
                                    <div class="col-sm-4"><h6 class="text-uppercase">Programme Type </h6>
                                        <span class="text-uppercase">
                                        <?php echo ($row3['type'] != '') ? $row3['type'] : 'none' ;?></span><hr/>
                                    </div>
                                    <div class="col-sm-4"><h6 class="text-uppercase">Programme</h6>
                                        <span class="text-uppercase"><?php echo ($row3['programme'] != '') ? $row3['programme'] : 'none' ;?></span><hr/>
                                    </div>
                                    <div class="col-sm-4"><h6 class="text-uppercase">Department</h6>
                                        <span class="text-uppercase"><?php echo ($row3['dept'] != '') ? $row3['dept'] : 'none' ;?></span><hr/>
                                    </div>
                                </div>
                                <!---======END OF PROPOSED STUDY INFORMATION =================--->
                                <div class="card-header" style="background-color: #1f0844">
                                    <h6 class="text-uppercase text-white">Next of Kin Information</h6></div>
                                <div class="row">
                                    <div class="col-sm-4"><h6 class="text-uppercase">Surname </h6>
                                        <span class="text-uppercase">
                                        <?php echo ($row4['surname'] != '') ? $row4['surname'] : 'none' ;?></span><hr/>
                                    </div>
                                    <div class="col-sm-4"><h6 class="text-uppercase">Firstname </h6>
                                        <span class="text-uppercase">
                                        <?php echo ($row4['firstname'] != '') ? $row4['firstname'] : 'none' ;?></span><hr/>
                                    </div>
                                    <div class="col-sm-4"><h6 class="text-uppercase">Middlename</h6>
                                        <span class="text-uppercase">
                                        <?php echo ($row4['lastname'] != '') ? $row4['lastname'] : 'none' ;?></span><hr/>
                                    </div>
                                    <div class="col-sm-4"><h6 class="text-uppercase">Address</h6>
                                        <span class="text-uppercase">
                                        <?php echo ($row4['address'] != '') ? $row4['address'] : 'none' ;?></span><hr/>
                                    </div>
                                    <div class="col-sm-4"><h6 class="text-uppercase">Country </h6>
                                        <span class="text-uppercase">
                                        <?php echo ($row4['country'] != '') ? $row4['country'] : 'none' ;?></span><hr/>
                                    </div>
                                    <div class="col-sm-4"><h6 class="text-uppercase">State</h6>
                                        <span class="text-uppercase">
                                        <?php echo ($row4['state'] != '') ? $row4['state'] : 'none' ;?></span><hr/>
                                    </div>
                                    <div class="col-sm-4"><h6 class="text-uppercase">City</h6>
                                        <span class="text-uppercase">
                                        <?php echo ($row4['city'] != '') ? $row4['city'] : 'none' ;?></span><hr/>
                                    </div>
                                    <div class="col-sm-4"><h6 class="text-uppercase">Phone Number</h6>
                                        <span class="text-uppercase"><?php echo ($row['phone'] != '') ? $row['phone'] : 'none' ;?>
                                        </span><hr/>
                                    </div>
                                </div>
                                <!-----==================END OF NEXT OF KIN INFORMATION=============    -->
                                <div class="card-header" style="background-color: #1f0844">
                                   <h6 class="text-uppercase text-white">Educational History </h6></div>
                                <?php $i=0;
                                while($row5 = $education->fetch_assoc()){ $i++;  ?>
                                <div class="row">
                                    <div class="col-sm-4"><h6 class="text-uppercase">College/University </h6>
                                        <span class="text-uppercase">
                                        <?php echo ($row5['college'] != '') ? $row5['college'] : 'none' ;?></span><hr/>
                                    </div>
                                    <div class="col-sm-4"><h6 class="text-uppercase">Country </h6>
                                        <span class="text-uppercase">
                                        <?php echo ($row5['country'] != '') ? $row5['country'] : 'none' ;?></span><hr/>
                                    </div>
                                    <div class="col-sm-4"><h6 class="text-uppercase">State</h6>
                                        <span class="text-uppercase">
                                        <?php echo ($row5['state'] != '') ? $row5['state'] : 'none' ;?></span><hr/>
                                    </div>
                                    <div class="col-sm-4"><h6 class="text-uppercase">City</h6>
                                        <span class="text-uppercase">
                                        <?php echo ($row5['city'] != '') ? $row5['city'] : 'none' ;?></span><hr/>
                                    </div>
                                    <div class="col-sm-4"><h6 class="text-uppercase">Enrolled From</h6>
                                        <span class="text-uppercase">
                                        <?php echo ($row5['enrollfrom'] != '') ? $row5['enrollfrom'] : 'none' ;?></span><hr/>
                                    </div>
                                    <div class="col-sm-4"><h6 class="text-uppercase">Enrolled To</h6>
                                        <span class="text-uppercase">
                                        <?php echo ($row5['enrollto'] != '') ? $row5['enrollto'] : 'none' ;?></span><hr/>
                                    </div>
                                    <div class="col-sm-4"><h6 class="text-uppercase">Degree</h6>
                                        <span class="text-uppercase">
                                        <?php echo ($row5['degree'] != '') ? $row5['degree'] : 'none' ;?></span><hr/>
                                    </div>
                                </div>
                                <?php } ?>
                                <!---==============END OF EDUCATIONAL HISTORY ==================-->
                                <div class="card-header" style="background-color: #1f0844">
                                  <h6 class="text-uppercase text-white">Work Experience </h6></div>
                                <?php $i=0;
                                while($row6 = $work->fetch_assoc()){ $i++;  ?>
                                <div class="row">
                                    <div class="col-sm-6"><h6 class="text-uppercase">Company Name </h6>
                                        <span class="text-uppercase">
                                        <?php echo ($row6['company'] != '') ? $row6['company'] : 'none' ;?></span><hr/>
                                    </div>
                                    <div class="col-sm-6"><h6 class="text-uppercase">Position </h6>
                                        <span class="text-uppercase">
                                        <?php echo ($row6['position'] != '') ? $row6['position'] : 'none' ;?></span><hr/>
                                    </div>
                                    <div class="col-sm-6"><h6 class="text-uppercase">Start date</h6>
                                        <span class="text-uppercase">
                                        <?php echo ($row6['startdate'] != '') ? $row6['startdate'] : 'none' ;?></span><hr/>
                                    </div>
                                    <div class="col-sm-6"><h6 class="text-uppercase">End date</h6>
                                        <span class="text-uppercase">
                                        <?php echo ($row6['endate'] != '') ? $row6['endate'] : 'none' ;?></span><hr/>
                                    </div>
                                    <!-- <div class="col-sm-4"><h6 class="text-uppercase">Certificates</h6>
                                        <span class="text-uppercase">
                                        <?php echo ($row6['cert'] != '') ? $row6['cert'] : 'none' ;?></span><hr/>
                                    </div> -->
                                </div>
                                <?php } ?>
                                <!----=================END OF WORK EXPERIENCE ----=================-->
                                <!----=================START OF REFEREE INFORMATION--=================-->
                                <div class="card-header" style="background-color: #1f0844">
                                  <h6 class="text-uppercase text-white">Referees  Information </h6>
                                </div>
                                <table class="table table-striped table-bordered">
                                    <thead>
                                        <th>Name</th>
                                        <th>Position</th>
                                        <th>Address</th>
                                        <th>Phone</th>
                                        <th>Email</th>
                                    </thead>
                                    <tbody>
                                        <td><?php echo $row7['name'] != '' ? $row7['name'] : ''; ?></td>
                                        <td><?php echo $row7['position'] != '' ? $row7['position']: ''; ?></td>
                                        <td><?php echo $row7['address'] != '' ? $row7['address']: ''; ?></td>
                                        <td><?php echo $row7['phone'] != '' ? $row7['phone']: ''; ?></td>
                                        <td><?php echo $row7['email'] != '' ? $row7['email']: ''; ?></td>
                                    </tbody>
    
                                    <thead>
                                        <th>Name</th>
                                        <th>Position</th>
                                        <th>Address</th>
                                        <th>Phone</th>
                                        <th>Email</th>
                                    </thead>
                                    <tbody>
                                        <td><?php echo $row7['name2'] != '' ? $row7['name2'] : ''; ?></td>
                                        <td><?php echo $row7['position2'] != '' ? $row7['position2']: ''; ?></td>
                                        <td><?php echo $row7['address2'] != '' ? $row7['address2']: ''; ?></td>
                                        <td><?php echo $row7['phone2'] != '' ? $row7['phone2']: ''; ?></td>
                                        <td><?php echo $row7['email2'] != '' ? $row7['email2']: ''; ?></td>
                                    </tbody>
                                    <thead>
                                        <th>Name</th>
                                        <th>Position</th>
                                        <th>Address</th>
                                        <th>Phone</th>
                                        <th>Email</th>
                                    </thead>
                                    <tbody>
                                        <td><?php echo $row7['name3'] != '' ? $row7['name3'] : ''; ?></td>
                                        <td><?php echo $row7['position3'] != '' ? $row7['position3']: ''; ?></td>
                                        <td><?php echo $row7['address3'] != '' ? $row7['address3']: ''; ?></td>
                                        <td><?php echo $row7['phone3'] != '' ? $row7['phone3']: ''; ?></td>
                                        <td><?php echo $row7['email3'] != '' ? $row7['email3']: ''; ?></td>
                                    </tbody>
                                </table>
                                <!--==========END OF REFEREES INFORMATION ---==================--->
                                <?php if($row3['type'] == 'm.sc'){ ?>
                                <div class="card-header" style="background-color: #1f0844">
                                  <h6 class="text-uppercase text-white">Statement of Purpose</h6>
                                </div>
                                <h6>Statement of Purpose is downlodable below</h6>
                                <a href="uploads/purpose/<?php echo $row7['purpose']?>">
                                    <?php echo $row7['purpose'] != '' ? 
                                    '<span style="color:green">Download</span>' : '<a href="#">Nil</a>'?>
                                </a>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php if($row['status'] != 1){?>
                    <div class="tab-pane container" id="reg">
                        <h3 style="color: red">Are you sure you want to submit this application ?</h3>
                        <p style="color: red">Once you submit this application you can't edit your application again!!!</p>
                        <form method="POST">
                            <button type="submit" class="btn btn-primary" name="FinalSubmission">
                            Click Here to Submit</button>
                            <a href="index.php" 
                            class="btn btn-primary" id="back"><i class="fa fa-arrow-left"></i> Go Back</a>
                        </form>
                    </div>
                <?php } ?>
            </div>
        </div>


        <!-- jQuery  -->
        <script src="assets/js/jquery.min.js"></script>
        <script src="assets/js/bootstrap.bundle.min.js"></script>
        <script src="assets/js/jquery.slimscroll.js"></script>
        <script src="assets/js/waves.min.js"></script>
        <script src="assets/js/lga.min.js"></script>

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
                        
    
       
        
