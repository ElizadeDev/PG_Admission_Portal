<!-- Top Bar Start -->
<?php
    if(isset($_SESSION['report'])){ 
            echo '<div class="alert alert-success alert-dismissible" style="position:fixed; top:10px; right:10px; z-index:100000">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <i class="icon fa fa-check"></i>  &nbsp;&nbsp;<b>' . $_SESSION['report'] . '</b>&nbsp;&nbsp;&nbsp;&nbsp;
                </div>';
                unset($_SESSION['report']); }
        elseif(isset($report)){ $pro->Alert();}
        ?>
            <div class="topbar">
                <!-- LOGO -->
                <div class="topbar-left">
                    <a href="admin-dashboard.php" class="logo">
                        <span><img src="assets/images/elizlogo.jpg" alt=""></span>
                        <i><img src="assets/images/elizlogo.jpg" alt="" height="25"></i>
                    </a>
                </div>
                <!--End Logo-->

                <nav class="navbar-custom">
                    <ul class="navbar-right list-inline float-right mb-0">
                        <!-- notification -->
                        <li class="dropdown notification-list list-inline-item"></li>
                        <!--end notification -->
                        <li class="dropdown notification-list list-inline-item">
                            <div class="dropdown notification-list nav-pro-img">
                                <a class="dropdown-toggle nav-link arrow-none waves-effect nav-user" data-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                                    <img src="<?php if(empty($row['photo'])){?> assets/images/dummy.png <?php }else{?>uploads/<?php echo $row['photo'] ?> <?php } ?>"
                                    alt="pics">
                                </a>
                                <div class="dropdown-menu dropdown-menu-right profile-dropdown ">
                                    <!-- item-->
                                    <a class="dropdown-item" href="#"><i class="mdi mdi-account-circle m-r-5"></i> Profile</a>
                                    <a class="dropdown-item" href="#"><i class="mdi mdi-lock-open-outline m-r-5"></i> Change Password</a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item text-danger" href="logout.php"><i class="mdi mdi-power text-danger"></i> Logout</a>
                                </div>
                            </div>
                        </li>
                    </ul>

                    <ul class="list-inline menu-left mb-0">
                        <li class="float-left">
                            <button class="button-menu-mobile open-left waves-effect">
                                <i class="mdi mdi-menu"></i>
                            </button>
                        </li>
                    </ul>
                </nav>
            </div>
            <!-- Top Bar End -->
            <!-- ========== Left Sidebar Start ========== -->
            <div class="left side-menu">
                <div class="slimscroll-menu" id="remove-scroll">
                    <!--- Sidemenu -->
                    <div id="sidebar-menu">
                        <!-- Left Menu Start ti-view-grid -->
                        <ul class="metismenu" id="side-menu">
                            <li class="menu-title">Main</li>
                            <li>
                                <a id="#" href="admin-dashboard.php" class="waves-effect">
                                    <i class="ti-home "></i><span> Dashboard </span>
                                </a>
                            </li>
                            <li>
                                <a href="allapplicant.php" class="waves-effect">
                                    <i class="ti-user"></i> <span> Ongoing Applications</span>
                                </a>
                                <!-- <a href="javascript:void(0);" class="waves-effect"><i class="ti-user"></i>
                                    <span> All-Applicant<span class="float-right menu-arrow">
                                    <i class="mdi mdi-chevron-right"></i></span> </span>
                                </a>
                                <ul class="submenu">
                                    <li><a href="allapplicant.php">Msc</a></li>
                                    <li><a href="#">Phd</a></li>
                                    <li><a href="#">Pgd</a></li>
                                    <li><a href="#">Phd</a></li>
                                </ul> -->
                            </li>
                            <li>
                                <a href="completed-applications.php" class="waves-effect">
                                    <i class="ti-plus"></i> <span> Completed Applications </span>
                                </a>
                            </li>
							<li>
                                <a href="sendreminder.php" class="waves-effect">
                                    <i class="ti-bell"></i> <span>Send Reminder</span>
                                </a>
                            </li>
                            <li>
                                <a href="addpaymentcategory.php" class="waves-effect">
                                    <i class="ti-support"></i> <span> Add Payment Category </span>
                                </a>
                            </li>
                            <li>
                                <a href="addprogramme.php" class="waves-effect">
                                    <i class="ti-package"></i> <span> Add Programme </span>
                                </a>
                            </li>
                            <li>
                                <a href="logout.php" class="waves-effect">
                                    <i class="mdi mdi-power"></i> <span> Logout </span>
                                </a>
                            </li>
                        </ul>

                    </div>
                    <!-- Sidebar -->
                    <div class="clearfix"></div>

                </div>
                <!-- Sidebar -left -->

            </div>
            <!-- Left Sidebar End -->