<nav class="navbar navbar-expand-md" style="background-color: #1f0844">
    <div class="container text-white">
        <a class="navbar-brand" href="index.php">
            <img src="assets/images/elizlogo.jpg" alt="Logo" style="width:30px;">
             <span class="text-white">ELIZADE UNIVERSITY</span></a>
        <button class="navbar-toggler" type="button" id="add" data-toggle="collapse" data-target="#collapsible" style="background-color: white;">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="collapsible">
            <ul class="navbar-nav text-white">
                <?php if($row['status'] != 1){?>
                    <li class="nav-item active"><a class="nav-link" href="index.php"><span class="text-white">Application Form</span></a></li>
                <?php } else {?>
                    <li class="nav-item active"><a class="nav-link" href="viewinformation.php"><span class="text-white">Preview Application</span></a></li>
               <?php } ?>
                <li class="nav-item active"><a class="nav-link" href="downloadref.php"><span class="text-white">Downloads</span></a></li>
                <li class="nav-item active"><a class="nav-link" href="#"><span class="text-white">Welcome <?php echo $_SESSION['email'] ?></span></a></li>
                <li class="nav-item"><a class="nav-link" href="logout.php"><span class="text-white">Logout</span></a></li>
            </ul>
        </div>
    </div>
</nav>
<?php $pro->check_login(); //$pro->FinalSubmission();
if(isset($_SESSION['report'])){ 
        echo '<div class="alert alert-success alert-dismissible" style="position:fixed; top:10px; right:10px; z-index:100000">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <i class="icon fa fa-check"></i>  &nbsp;&nbsp;<b>' . $_SESSION['report'] . '</b>&nbsp;&nbsp;&nbsp;&nbsp;
            </div>';
            unset($_SESSION['report']); }
            elseif(isset($_SESSION['report3'])){ 
                echo '<div class="alert alert-success alert-dismissible" style="position:fixed; top:10px; right:10px; z-index:100000">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                        <i class="icon fa fa-check"></i>  &nbsp;&nbsp;<b>' . $_SESSION['report3'] . '</b>&nbsp;&nbsp;&nbsp;&nbsp;
                    </div>';
                 
                }
					elseif(isset($_SESSION['report2'])){ 
                    echo '<div class="alert alert-danger alert-dismissible" style="position:fixed; top:10px; right:10px; z-index:100000">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <i class="icon fa fa-check"></i>  &nbsp;&nbsp;<b>' . $_SESSION['report2'] . '</b>&nbsp;&nbsp;&nbsp;&nbsp;
                        </div>';
                     unset($_SESSION['report2']);
                    }
                    elseif(isset($report)){ $pro->Alert();}
                    unset($_SESSION['report3']);
    ?>   