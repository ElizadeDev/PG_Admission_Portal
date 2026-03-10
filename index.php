<?php include('base.php'); ?><?php $page_name = 'personal' ; ?>
                                <!---Tab panes for personal information-->
                                <div class="tab-content">
                                    <div class="tab-pane active container" id="personal">
                                    </br>
                                    <div style="background-color:#0f024a; color: white; text-align: center; padding: 0px; border-radius: 1px;">
                                        <h6>PERSONAL INFORMATION</h6>
                                    </div></br>
                                        <form method="POST" enctype="multipart/form-data">
                                            <div class="row mt-2">
                                                <div class="col-md-4 mt-1 mb-1">
                                                    <div class="form-group">
                                                        <label for="title">Title</label>
                                                        <select name="title"  id="title" class="form-control" required>
                                                            <option value="" disabled <?php echo ($row['title'] == '') ? 'selected' : ''; ?>>select title</option>
                                                            <option value="Mr" <?php echo ($row['title'] == 'Mr') ? 'selected' : ''; ?>>Mr</option>
                                                            <option value="Mrs" <?php echo ($row['title'] == 'Mrs') ? 'selected' : ''; ?>>Mrs</option>
                                                            <option value="Miss" <?php echo ($row['title'] == 'Miss') ? 'selected' : ''; ?>>Miss</option>
                                                            <option value="Ms" <?php echo ($row['title'] == 'Ms') ? 'selected' : ''; ?>>Ms</option>
                                                            <option value="Dr" <?php echo ($row['title'] == 'Dr') ? 'selected' : ''; ?>>Dr</option>
                                                            <option value="Chief" <?php echo ($row['title'] == 'Chief') ? 'selected' : ''; ?>>Chief</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 mt-1 mb-1">
                                                    <div class="form-group">
                                                        <label for="surname">Surname<span id="star">*</span></label>
                                                        <input type="text" class="form-control" name="surname" id="surname" 
                                                        value="<?php $val = $row['surname']; echo ($val == '') ? '' : $val;  ?>" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 mt-1 mb-1">
                                                    <div class="form-group">
                                                        <label for="firstname">Firstname<span id="star">*</span></label>
                                                        <input type="text" class="form-control" name="firstname" id="firstname" 
                                                        value="<?php $val = $row['firstname']; echo ($val == '') ? '' : $val;  ?> " required>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 mt-1 mb-1">
                                                    <div class="form-group">
                                                        <label for="lastname">Middlename</label>
                                                        <input type="text" class="form-control" name="lastname" id="lastname"
                                                        value="<?php $val = $row['lastname']; echo ($val == '') ? '' : $val;  ?> ">
                                                    </div>
                                                </div>
                                                <div class="col-md-4 mt-1 mb-1">
                                                    <div class="form-group">
                                                        <label for="marital">Marital<span id="star">*</span></label>
                                                        <select name="marital" id="marital" class="form-control" required>
                                                        <option value="" disabled <?php echo ($row['marital'] == '') ? 'selected' : ''; ?>>select status</option>
                                                            <option value="single" <?php echo ($row['marital'] == 'single') ? 'selected' : ''; ?>>Single</option>
                                                            <option value="married" <?php echo ($row['marital'] == 'married') ? 'selected' : ''; ?>>Married</option>
                                                            <option value="divorced" <?php echo ($row['marital'] == 'divorced') ? 'selected' : ''; ?>>Divorced</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 mt-1 mb-1">
                                                    <div class="form-group">
                                                        <label for="mad">Maidename</label>
                                                        <input type="text" class="form-control" name="maidename" id="mad" 
                                                        value="<?php $val = $row['maidename']; echo ($val == '') ? '' : $val;  ?> ">
                                                    </div>
                                                </div>
                                                <div class="col-md-4 mt-1 mb-1">
                                                    <div class="form-group">
                                                        <label for="phone">Phone Number<span id="star">*</span></label>
                                                        <input type="number" class="form-control" name="phone" id="phone" minlength="11" maxlength="14"
                                                        placeholder="e.g. 08********"
                                                        value="<?php echo $row['phone'] != '' ? $row['phone'] : ''; ?>" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 mt-1 mb-1">
                                                    <div class="form-group">
                                                    <label for="sex">Gender</label>
                                                    <select name="sex" id="sex" class="form-control" required>
                                                        <option value="" disabled <?php echo ($row['sex'] == '') ? 'selected' : ''; ?>>select gender</option>
                                                        <option value="1" <?php echo ($row['sex'] == '1') ? 'selected' : ''; ?>>Male</option>
                                                        <option value="2" <?php echo ($row['sex'] == '2') ? 'selected' : ''; ?>>Female</option>
                                                    </select>
                                                </div>
                                                </div>
                                                <div class="col-md-4 mt-1 mb-1">
                                                    <div class="form-group">
                                                        <label for="address">Address<span id="star">*</span></label>
                                                        <input type="text" class="form-control" name="address" id="address"
                                                        value="<?php $val = $row['address']; echo ($val == '') ? '' : $val;  ?>" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 mt-1 mb-1">
                                                    <div class="form-group">
                                                        <label for="nation">Nationality<span id="star">*</span></label>
                                                        <input type="text" class="form-control" name="nation" id="nation"
                                                        value="<?php $val = $row['nationality']; echo ($val == '') ? '' : $val;  ?>" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 mt-1 mb-1">
                                                    <div class="form-group">
                                                        <label for="state">State<span id="star">*</span></label>
                                                        <select onchange="toggleLGA(this);" name="state"  id="state" class="form-control">
                                                            <?php include('includes/state.php'); ?>
                                                        </select>
                                                    </div>
                                                </div>  
                                                <div class="col-md-4 mt-1 mb-1">
                                                    <div class="form-group">
                                                        <label for="lga">Local Govt<span id="star">*</span></label>
                                                        <select name="lga" id="lga" class="form-control select-lga" required></select>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 mt-1 mb-1">
                                                    <div class="form-group">
                                                        <label for="city">City<span id="star">*</span></label>
                                                        <input type="text" class="form-control" name="city" id="city" 
                                                        value="<?php $val = $row['city']; echo ($val == '') ? '' : $val;  ?>" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 mt-1 mb-1">
                                                    <div class="form-group">
                                                        <label for="religion">Religion</label>
                                                        <input type="text" class="form-control" name="religion" id="religion"
                                                        value="<?php $val = $row['religion']; echo ($val == '') ? '' : $val;  ?> ">
                                                    </div>
                                                </div>
                                                <div class="col-md-4 mt-1 mb-1">
                                                    <div class="form-group">
                                                        <label for="dob">Date of birth<span id="star">*</span></label>
                                                        <input type="date" class="form-control" name="dob" id="dob" 
                                                        value="<?php $val = $row['dob']; echo ($val == '') ? '' : $val;  ?>" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-12 mt-1 mb-1">
                                                    <div class="form-group">
                                                        <label for="photo">Upload Passport<span id="star">*</span></label>
                                                        <input type="file"  class="form-control-file border"
                                                        name="photo" id="photo" required>
                                                        <small style="color: red">Image uploaded should be less than 1MB</small>
                                                    </div>
                                                </div>
                                            
                                                <div class="submitsection">
                                                    <button type="submit" class="btn btn-primary ml-3" 
                                                      name="SavePersonal">
                                                        <i class="fa fa-user"></i> Save And Proceed
                                                    </button>
                                                   
                                                </div>
                                            </div>
                                            <a href="contact.php" class="btn btn-primary btn-sm ml-2 mt-1" style="font-size: 15px; float: right;">
                                                    Next <i class="fa fa-arrow-right"></i>
                                            </a>
                                        </form>
                                    </div>
                            
                                    <!--==================START OF CONTACT INFORMATION FORM ================-->
                                    
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
            <!-- end container-fluid -->
        </div>
        <!-- page wrapper end -->

        <!-- Footer -->
        <?php include('includes/footer.php');  ?>