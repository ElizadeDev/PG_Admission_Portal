<?php include('base.php'); ?><?php $page_name = 'kin' ; ?>
                                <!---Tab panes for personal information-->
                                <!--==================END OF PROPOSED STUDY INFORMATION FORM ================-->
                                <!----================Start OF KIN INFORMATION===============-->
                                <div class="tab-pane container" id="kin">
                                </br>
                                    <div style="background-color:#0f024a; color: white; text-align: center; padding: 0px; border-radius: 1px;">
                                        <h6>NEXT OF KIN INFORMATION</h6>
                                    </div></br>
                                    <form method="POST">
                                        <div class="row mt-2">
                                            <div class="col-md-4 mt-1 mb-1">
                                                <div class="form-group">
                                                    <label for="surname">Surname<span id="star">*</span></label>
                                                    <input type="text" class="form-control" name="surname" id="surname"
                                                    value="<?php echo $row4['surname'] != '' ? $row4['surname'] : '';  ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mt-1 mb-1">
                                                <div class="form-group">
                                                    <label for="firstname">Firstname<span id="star">*</span></label>
                                                    <input type="text" class="form-control" name="firstname" id="firstname"
                                                    value="<?php echo $row4['firstname'] != '' ? $row4['firstname'] : '';  ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mt-1 mb-1">
                                                <div class="form-group">
                                                    <label for="lastname">Middlename</label>
                                                    <input type="text" class="form-control" name="lastname" id="lastname"
                                                    value="<?php echo $row4['lastname'] != '' ? $row4['lastname'] : '';  ?> ">
                                                </div>
                                            </div>
                                            <div class="col-md-4 mt-1 mb-1">
                                                <div class="form-group">
                                                    <label for="address">Address<span id="star">*</span></label>
                                                    <input type="text" class="form-control" name="address" id="address"
                                                    value="<?php echo $row4['address'] != '' ? $row4['address'] : '';  ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mt-1 mb-1">
                                                <div class="form-group">
                                                    <label for="nation">Country<span id="star">*</span></label>
                                                    <input type="text" class="form-control" name="nation" id="nation"
                                                    value="<?php echo $row4['country'] != '' ? $row4['country'] : '';  ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mt-1 mb-1">
                                                <div class="form-group">
                                                    <label for="state">State<span id="star">*</span></label>
                                                    <input type="text" class="form-control" name="state" id="state"
                                                    value="<?php echo $row4['state'] != '' ? $row4['state'] : '';  ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mt-1 mb-1">
                                                <div class="form-group">
                                                    <label for="city">City<span id="star">*</span></label>
                                                    <input type="text" class="form-control" name="city" id="city"
                                                    value="<?php echo $row4['city'] != '' ? $row4['city'] : '';  ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mt-1 mb-1">
                                                <div class="form-group">
                                                    <label for="phone">Phone No<span id="star">*</span></label>
                                                    <input type="number" class="form-control" name="phone" id="phone" minlength="11" maxlength="14"
                                                    placeholder="e.g. 08*********"
                                                    value="<?php echo $row4['phone'] != '' ? $row4['phone'] : ''; ?>" required>
                                                </div>
                                            </div> 
                                        </div>
                                        <div class="submitsection">
                                            <button type="submit" class="btn btn-primary ml-1" 
                                                name="SaveKinInfo">
                                                <i class="fa fa-user"></i> Save And Proceed
                                            </button>
                                        </div> 
                                        <a  href="education.php" class="btn btn-primary btn-sm ml-2 mt-1"class="ml-2" style="font-size: 15px; float: right">Next <i class="fa fa-arrow-right"></i></a>
                                        <a  href="study.php" class="btn btn-primary btn-sm mt-1" style="font-size: 15px; float: right"><i class="fa fa-arrow-left"></i> Previous</a>
                                    </form>
                                </div>
                                    <!----================END OF KIN INFORMATION===============-->
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
            <!-- end container-fluid -->
        </div>
        <!-- page wrapper end -->

        <!-- Footer -->
        <?php include('includes/footer.php');?>
        <!-- End Footer -->
    

     