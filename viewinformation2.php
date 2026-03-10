<?php //error_reporting(0);
    session_start(); ob_start();
    require_once("includes/connection.php");  
    require_once("includes/class.php");

    
    $id = $_GET['applicantid'];
    $row = $pro->retainData('user', 'id', $id); //print json_encode($row); exit;  return data from user tb
    $row2 = $pro->retainData('contact', 'id', $id);  //print json_encode($row2); exit; return data from contact tb
    $row3 = $pro->retainData('study', 'id', $id);  //print json_encode($row3); exit; return data from study tb
    $row4 = $pro->retainData('relation', 'id', $id);  //print json_encode($row4); exit; return data from relation tb
    //$row5 = $pro->retainData('education', 'id', $id); // print json_encode($row5); exit; return data from education tb
   // $row6 = $pro->retainData('work', 'id', $id);  //print json_encode($row6); exit; return data from worktb
    $row7 = $pro->retainData('referees', 'id', $id);
    $row8 = $pro->retainData('nysc', 'id', $id);

    $education = $db->query("SELECT * FROM education WHERE id='$id'");
    $nysc = $db->query("SELECT * FROM nysc WHERE id='$id'");
    $work = $db->query("SELECT * FROM work WHERE id='$id'");

    //$checkpaid = $pro->retainData('user', 'id', $id);
    // $ispaid = $checkpaid['ispaid'];
    
    // if($ispaid != 1){
    //     header('location: applicantpayment.php');
    // }
    //check if has clicked the final submit button ..
   // $checkstatus = $db->query("SELECT * FROM user WHERE id='$id'");
	//$result = $checkstatus->fetch_assoc();

    // if($result['status'] == 1){
    //     header('location: proceed.php');
    // }
    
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
        <?//php include('includes/metas.php'); ?>
        <!-- page wrapper start -->
        <div class="container mb-5 mt-2">
            <div class="container-fluid">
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
                                <div class="row mb-2">
                                   <div class="col-sm-12">
                                        <div class="banner">
                                            <img src="assets/images/elizlogo.jpg"  alt="Logo" 
                                            style="float:left; width: 80px; margin-left: 20px; margin-top: -25px"> 
                                            <div class="text-center">
                                                <h4 style="font-size: 28px">ELIZADE UNIVERSITY, ILARA-MOKIN, ONDO STATE</h4>
                                                <h6 style="font-size: 25px">Website: <span style="text-decoration: underline;">www.elizadeuniversity.edu.ng</span></h6> 
                                                    <h6>Email: <span style="text-decoration: underline;"> info@elizadeuniversity.edu.ng</span></h6> 
                                                <img class="img-thumbnail " style="width:95px; height:95px; float:right; margin-top: -110px;" 
                                            src="<?php if(empty($row['photo'])){?> assets/images/dummy.png <?php }else{?>uploads/<?php echo $row['photo'] ?> <?php } ?>"
                                                alt="User profile picture"> 
                                            </div>
                                            
                                        </div>
                                   </div>
                                </div>
                                
                                <div class="card-header" style="background-color: #1f0844">
                                  <h6 class="text-uppercase text-white">Personal Information </h6>
                                </div>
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
                                <div class="card-header" style="background-color: #1f0844">
                                   <h6 class="text-uppercase text-white">Contact Information</h6>
                                </div>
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
                                    <h6 class="text-uppercase text-white">Proposed Course of Study</h6>
                                </div>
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
                                    <h6 class="text-uppercase text-white">Next of Kin Information</h6>
                                </div>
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
                                    <h6 class="text-uppercase text-white">Educational History </h6>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th>S/N</th>
                                                <th>College/University</th>
                                                <th>Country</th>
                                                <th>State</th>
                                                <th>City</th>
                                                <th colspan="2"  style="text-align: center"><span>  Enrolled</span><br>
                                                <span style="float:left">From</span><span style="float:right">To</span></th>
                                                <th>Diploma/Degree</th>
                                                <th>Certificate</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php  $i= 0; 
                                        while($rowedu = $education->fetch_assoc()){ $i++ ; ?>
                                            <tr style="display: 
                                                <?php if(($rowedu['college'] == '') || ($rowedu['enrollfrom'] == '') || ($rowedu['enrollto'] == '')){
                                                    echo 'none';
                                                }else{ echo 'show'; }  ?>">
                                            
                                                <td><?php echo $i; ?></td>
                                                <td><?php echo $rowedu['college'] != '' ? $rowedu['college'] : 'No data' ?></td>
                                                <td><?php echo $rowedu['country'] != '' ? $rowedu['country'] : 'No data';?></td>
                                                <td><?php echo $rowedu['state'] != '' ? $rowedu['state'] : 'No data';?></td>
                                                <td><?php echo $rowedu['city'] != '' ? $rowedu['city'] : 'No data';?></td>
                                                <td><?php echo $rowedu['enrollfrom']!= '' ? $rowedu['enrollfrom'] : 'No data'; ?></td>
                                                <td><?php echo $rowedu['enrollto'] != '' ? $rowedu['enrollto'] : 'No data';?></td>
                                                <td><?php echo $rowedu['degree'] != '' ? $rowedu['degree'] : 'No data';?></td>
                                                <td><a href="uploads/certificates/<?php echo $rowedu['cert']?>">
                                                        <?php echo $rowedu['cert'] != '' ? 
                                                        '<span style="color:green">Download</span>' : '<a href="#">Null</a>'?>
                                                    </a>
                                                </td>
                                            </tr>
                                        </tbody> <?php } ?>          
                                    </table>
                                </div>
                                <!---==============END OF EDUCATIONAL HISTORY ==================-->

                                <div class="card-header" style="background-color: #1f0844">
                                    <h6 class="text-uppercase text-white">NYSC/EXCEPTION LETTER </h6>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th>S/N</th>
                                                <th>Certificate Type</th>
                                                <th>Certificate</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php  $i= 0; 
                                        while($row8 = $nysc->fetch_assoc()){ $i++ ; ?>
                                            <tr style="display: 
                                                <?php if(($row8['degree'] == '') || ($row8['cert'] == '')){
                                                    echo 'none';
                                                }else{ echo 'show'; }  ?>">
                                            
                                                <td><?php echo $i; ?></td>
                                                <td><?php echo $row8['degree'] != '' ? $row8['degree'] : 'No data';?></td>
                                                <td><a href="uploads/nysc/<?php echo $row8['cert']?>">
                                                        <?php echo $row8['cert'] != '' ? 
                                                        '<span style="color:green">Download</span>' : '<a href="#">Null</a>'?>
                                                    </a>
                                                </td>
                                            </tr>
                                        </tbody> <?php } ?>          
                                    </table>
                                </div>
                                <!---==============END OF NYSC UPLOAD ==================-->
                                <div class="card-header" style="background-color: #1f0844">
                                    <h6 class="text-uppercase text-white">Work Experience </h6>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th>S/N</th>
                                                <th>Company Name</th>
                                                <th>Position</th>
                                                <th>Start Date</th>
                                                <th>End Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php  $i= 0; 
                                        while($rowork = $work->fetch_assoc()){ $i++ ; ?>
                                            <tr style="display: 
                                                <?php if(($rowork['company'] == '') || ($rowork['position'] == '') || ($rowork['startdate'] == '')
                                                || ($rowork['endate'] == '')){
                                                    echo 'none';
                                                }else{ echo 'show'; }  ?>">
                                                <td><?php echo $i; ?></td>
                                                <td><?php echo $rowork['company'] != '' ? $rowork['company'] : 'No data'; ?></td>
                                                <td><?php echo $rowork['position'] != '' ? $rowork['position'] : 'No data'; ?></td>
                                                <td><?php echo $rowork['startdate'] != '' ? $rowork['startdate'] : 'No data'; ?></td>
                                                <td><?php echo $rowork['endate'] != '' ? $rowork['endate'] : 'No data'; ?></td>
                                            </tr>
                                        </tbody> <?php } ?>          
                                    </table>
                                </div>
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

                <a href="<?php echo $row['status'] == 1 ? 'completed-applications.php' : 'allapplicant.php'?>" 
                class="btn btn-primary" id="back"><i class="fa fa-arrow-left"></i> Go Back
                </a> 
                <button class="btn btn-primary" style="float: right" onclick="myPrint();" id="but">Print Information</button>      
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
        <script>
             function myPrint(){
                $('#but').hide();
                $('#back').hide();
                window.print();
             }
        </script>



    </body>
</html>                    
    
       
        
