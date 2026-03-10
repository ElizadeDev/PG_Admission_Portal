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
         <?php if(isset($report)){$pro->Alert();} ?>
        <!-- page wrapper start -->
        <div class="container">
            <div class="container-fluid">
                <div class="page-title-box">
                    <div class="row align-items-center">
                        <div class="col-sm-12">
                            <?php 
                                 if(isset($_GET['applicantID']) && isset($_GET['refemail'])){
                                      $refemail = $_GET['refemail'];
                                      $checkSubmit = $db->query("SELECT * FROM refereeform WHERE refemail='$refemail'") or die("Connection Error");
                                      if($checkSubmit->num_rows == 1){ ?>
                                           <div class="card shadow-lg">
                                                <div class="card-body">
                                                     <h3 class="text-success">Congratulations !!! Your Referee Form has been submitted Successfully 
                                                       <small>Thanks.</small> 
                                                    </h3>
                                                </div>
                                            </div>
                                     <?php } else {?>
                            <div class="card shadow-lg">
                                <div class="card-header" style="background-color: #1f0844">
                                    <h6 class="text-uppercase text-white"><a class="navbar-brand" href="#">
                                         <img src="assets/images/elizlogo.jpg" alt="Logo" style="width:30px;">
                                         <span class="text-white">ELIZADE UNIVERSITY</span></a> <p><b>Please complete the Referee Form below </b></p>
                                     </h6> 
                                </div>
                                <div class="card-body">
                                   <form method="post">
                                       <input type="hidden" name="applicantID" value="<?php echo $_GET['applicantID'] ?? 'none' ?>">
                                       <input type="hidden" name="refemail" value="<?php echo $_GET['refemail'] ?? 'none' ?>">
                                       <div class="form-group">
                                           <label for="capacity">In what capacity and for how long have you known the applicant?</label>
                                           <input type="text" name="capacity" id="capacity" class="form-control"  />
                                       </div>
                                       <div class="form-group">
                                           <label for="degree">To what degree does the applicant’s grades reflect his/her academic potential?</label>
                                           <input type="text" name="degree" id="degree" class="form-control"  />
                                       </div>
                                       <div class="form-group">
                                           <label for="emotion">Please describe any personal, physical or emotional characteristics 
                                           that you believe may impede the applicant’s success.</label>
                                           <input type="text" name="emotion" id="emotion" class="form-control"  />
                                       </div>
                                       <div class="form-group">
                                           <label for="dis">Describe the degree to which the applicant would be supportive of the distinctive mission of Elizade University “To produce graduates with the appropriate skills and knowledge for the development of the nation and global competitiveness”</label>
                                           <input type="text" name="dis" id="dis" class="form-control"  />
                                       </div>
                                       <h5 class="text-primary">Further Ratings: Please choose the appropriate option for each of the 
                                            listed qualities in the option below:
                                        </h5>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="intellect">Intellectual Ability</label>
                                                    <select name="intellect" id="intellect" class="form-control showList" required>
                                                        <option value="" disabled selected></option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="pursueStudy">Ability to pursue graduate study</label>
                                                    <select name="pursueStudy" id="pursueStudy" class="form-control showList" required>
                                                         <option value="" disabled selected></option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="grasp">Ability to grasp new concepts</label>
                                                    <select name="grasp" id="grasp" class="form-control showList" required>
                                                         <option value="" disabled selected></option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="creativity">Originality or intellectual creativity</label>
                                                    <select name="creativity" id="creativity" class="form-control showList" required>
                                                         <option value="" disabled selected></option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="mathThought">Mathematical or Logical thought</label>
                                                    <select name="mathThought" id="mathThought" class="form-control showList" required>
                                                         <option value="" disabled selected></option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="expression">Written or Oral expression</label>
                                                    <select name="expression" id="expression" class="form-control showList" required>
                                                         <option value="" disabled selected></option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="goals">Preseverance towards goals</label>
                                                    <select name="goals" id="goals" class="form-control showList" required>
                                                         <option value="" disabled selected></option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="thought">Independent thought</label>
                                                    <select name="thought" id="thought" class="form-control showList" required>
                                                         <option value="" disabled selected></option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="work">Ability to Work with Others</label>
                                                    <select name="work" id="work" class="form-control showList" required>
                                                         <option value="" disabled selected></option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="recommend">I would recommend the applicant’s admission to a Postgraduate Programme at EU</label>
                                                    <select name="recommend" class="form-control" required>
                                                         <option value="" disabled selected></option>
                                                         <option value="1">Without reservation </option> 
                                                         <option value="2">With reservation </option>
                                                         <option value="3">I am unable to recommend the applicant’s admission to a Postgraduate Programme at EU</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div><!---End of Row -->
                                        <div class="form-group">
                                            <label for="others">You are invited to add in the space below, any other comments which you think maybe relevant, and which could assist us in our evaluation of the applicant’s potential for Postgraduate studies and research.</label>
                                            <input type="text" name="others" id="others" class="form-control" placeholder="Add additional information" />
                                        </div>
                                        <h6 class="text-danger">Please confirm before submission<br/>
                                         Please note that once you submit, you can't edit the form again!!</h6>
                                        <button type="submit" name="RefereeSave" class="btn btn-primary">Click to Submit </button>   
                                   </form>
                                </div>
                            </div>
                            <?php }} else{ ?> 
                            <div class="card shadow-lg">
                                <div class="card-body">
                                     <h3 class="text-danger">Sorry Access Denied, Please click the link provided in your email address 
										 to access this page. 
                                     </h3>
                                </div>
                            </div>
                            <?php } ?>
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
        <script>
            $(document).ready(function(){
                 $.get("selectQuality.php",
                    function (response) {
                        //console.log(response);
                        $(".showList").append(response);  //append this class to the DOM
                    }
                );   
            })
        </script>
    </body>

</html>

