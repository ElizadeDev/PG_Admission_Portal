<?php //error_reporting(0);
    session_start(); ob_start();
    require_once("includes/connection.php");  
    require_once("includes/class.php");

    
    $id = $_SESSION['user_id'];
    $row = $pro->retainData('user', 'id', $id); //print json_encode($row); exit;  return data from user tb
    $row2 = $pro->retainData('contact', 'id', $id);  //print json_encode($row2); exit; return data from contact tb
    $row3 = $pro->retainData('study', 'id', $id);  //print json_encode($row3); exit; return data from study tb
    $row4 = $pro->retainData('relation', 'id', $id);  //print json_encode($row4); exit; return data from relation tb
    //$row5 = $pro->retainData('education', 'id', $id); // print json_encode($row5); exit; return data from education tb
   // $row6 = $pro->retainData('work', 'id', $id);  //print json_encode($row6); exit; return data from worktb
     $row7 = $pro->retainData('referees', 'id', $id);   

    $education = $db->query("SELECT * FROM education WHERE id='$id'");
    $nysc = $db->query("SELECT * FROM nysc WHERE id='$id'");
    $work = $db->query("SELECT * FROM work WHERE id='$id'");
    $programme = $db->query("SELECT * FROM programmelist");

    $ispaid = $row['ispaid'];
    
    if($ispaid != 1){
       header('location: applicantpayment.php');
    }
    //check if has clicked the final submit button ..
    // $checkstatus = $db->query("SELECT * FROM user WHERE id='$id'");
	// $result = $checkstatus->fetch_assoc();
    if($row['status'] == 1){
        header('location: proceed.php');
    }

    unset($_SESSION['verified']);
    
?>
<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
        <?php  $title = '' ;
            switch($_SERVER['PHP_SELF'])  {
                case '/index.php': 
                    $title = 'Personal information'; 
                    break;
                case '/contact.php': 
                    $title = 'Contact information'; 
                    break;
                case '/study.php': 
                    $title = 'Study information'; 
                    break;
                case '/kin.php': 
                    $title = 'Kin information'; 
                    break;
                case '/education.php': 
                    $title = 'Educational History'; 
                    break;
                case '/nysc-upload.php': 
                    $title = 'NYSC/Exception Upload'; 
                    break;
                case '/work.php': 
                    $title = 'Work Experience'; 
                    break;
				case '/additional.php': 
                    $title = 'Additional Information'; 
                    break;
                case '/statement.php': 
                    $title = 'Statement of purpose'; 
                    break;
                case '/complete.php': 
                    $title = 'Complete Registration '; 
                    break;
            } 
        ?>  
       
        <title><?php echo 'Elizade - '. $title ?></title>

        <meta content="Admin Dashboard" name="description" />
        <meta content="Themesbrand" name="author" />
        <link rel="shortcut icon" href="assets/images/elizlogo.jpg">
        <!--Jquery steps CSS -->
        <link rel="stylesheet" href="plugins/jquery-steps/jquery.steps.css">
        <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css">
        <link href="assets/css/icons.css" rel="stylesheet" type="text/css">
        <link href="assets/css/style.css" rel="stylesheet" type="text/css">

        <style>
            #star{
                color: red;
            }
        </style>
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
                            <h1 class="page-title">Post-Graduate Applicant Form</h1>
                        </div>
                         <!-- <?php //echo $pro->emailer('adusunkanmi333@gmail.com'); ?> -->
                        <div class="col-sm-6">
                            <div class="float-right d-none d-md-block">
                                <!-- <div class="dropdown">
                                    <a href="http://pgschool.elizadeuniversity.edu.ng/advert/pgadvert.pdf" class="btn btn-primary">
                                        <i class="mdi mdi-pencil mr-2"></i> Application Form Guide
                                    </a>
                                </div> -->
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end row -->

                <div class="row">
                    <div class="col-sm-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="card-text">
                                    <img class="img-thumbnail mr-5" style="width:145px; height: 145px; float:left" 
                                    src="<?php if(empty($row['photo'])){?> assets/images/dummy.png <?php }else{?>uploads/<?php echo $row['photo'] ?> <?php } ?>"
                                        alt="User profile picture">         
                                </div>
                                
                                <h2 class="mt-0 header-title">Fill in all information appropriately</h2>
                                <p class="text-muted m-b-30 font-14">sequentially as instructed </p>
                                <ul class="nav nav-tabs" id="myTab">
                                    <li class="nav-item">
                                       <a class="nav-link" style="color: <?php
                                       echo $_SERVER['PHP_SELF'] == '/index.php' ? 'green; text-decoration: underline;' : '' ?>" href="index.php">
                                        <span class="badge" style="background-color: black; color:white">1</span> Personal Information</a>
                                    </li>
                                    <li class="nav-item">
                                       <a class="nav-link" style="color: <?php
                                       echo $_SERVER['PHP_SELF'] == '/contact.php' ? 'green; text-decoration: underline;' : '' ?>" href="contact.php">
                                        <span class="badge" style="background-color: black; color:white">2</span> Contact Information</a>
                                    </li>
                                    <li class="nav-item">
                                       <a class="nav-link" style="color: <?php
                                       echo $_SERVER['PHP_SELF'] == '/study.php' ? 'green; text-decoration: underline;' : '' ?>" href="study.php">
                                        <span class="badge" style="background-color: black; color:white">3</span> Proposed Course of Study</a>
                                    </li>
                                    <li class="nav-item">
                                       <a class="nav-link" style="color: <?php
                                       echo $_SERVER['PHP_SELF'] == '/kin.php' ? 'green; text-decoration: underline;' : '' ?>" href="kin.php">
                                        <span class="badge" style="background-color: black; color:white">4</span> Next of Kin Information</a>
                                    </li>
                                    <li class="nav-item">
                                       <a class="nav-link" style="color: <?php
                                       echo $_SERVER['PHP_SELF'] == '/education.php' ? 'green; text-decoration: underline;' : '' ?>"href="education.php">
                                        <span class="badge" style="background-color: black; color:white">5</span> Educational History</a>
                                    </li>
                                    <li class="nav-item">
                                       <a class="nav-link" style="color: <?php
                                       echo $_SERVER['PHP_SELF'] == '/nysc-upload.php' ? 'green; text-decoration: underline;' : '' ?>"href="nysc-upload.php">
                                        <span class="badge" style="background-color: black; color:white">6</span> NYSC/Exception Letter Upload</a>
                                    </li>
                                    <li class="nav-item">
                                       <a class="nav-link" style="color: <?php
                                       echo $_SERVER['PHP_SELF'] == '/work.php' ? 'green; text-decoration: underline;' : '' ?>"href="work.php">
                                        <span class="badge" style="background-color: black; color:white">7</span> Work Experience</a>
                                    </li>
									<li class="nav-item">
                                       <a class="nav-link" style="color: <?php
                                       echo $_SERVER['PHP_SELF'] == '/additional.php' ? 'green; text-decoration: underline;' : '' ?>"href="additional.php">
                                        <span class="badge" style="background-color: black; color:white">8</span> Additional Information </a>
                                    </li>
                                    <li class="nav-item">
                                       <a class="nav-link" style="color: <?php
                                       echo $_SERVER['PHP_SELF'] == '/statement.php' ? 'green; text-decoration: underline;' : '' ?>"href="statement.php">
                                        <span class="badge" style="background-color: black; color:white">9</span> Statement of Purpose </a>
                                    </li>
                                    <li class="nav-item">
                                       <a class="nav-link" style="color: <?php
                                       echo $_SERVER['PHP_SELF'] == '/complete.php' ? 'green; text-decoration: underline;' : '' ?>" href="complete.php">
                                        <span class="badge" style="background-color: black; color:white">10</span> Complete Registration</a>
                                    </li>
                                </ul>
                                <!--===========The Contents ADDED BETWEEN======== -->
                            <!-- </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->
    
       
        