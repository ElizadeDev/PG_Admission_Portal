<?php include('base.php'); ?><?php $page_name = 'contact';?>
                                <!---Tab panes for personal information-->
                                <!--==================START OF CONTACT INFORMATION FORM ================-->
                                <!--==================START OF CONTACT INFORMATION FORM ================-->
                                <div class="tab-pane active container" id="contact">
                                </br>
                                    <div style="background-color:#0f024a; color: white; text-align: center; padding: 0px; border-radius: 1px;">
                                        <h6>CONTACT INFORMATION</h6>
                                    </div></br>
                                    <form method="POST">
                                        <div class="row mt-2">
                                            <div class="col-md-4 mt-1 mb-1">
                                                <div class="form-group">
                                                    <label for="email">Email Address<span id="star">*</span></label>
                                                    <input type="email" class="form-control" name="email" id="email" 
                                                    value="<?php echo $row['email'] != '' ? $row['email'] : '';  ?>" readonly>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mt-1 mb-1">
                                                <div class="form-group">
                                                    <label for="mobile">Mobile Phone No<span id="star">*</span></label>
                                                    <input type="number" class="form-control" name="mobile" id="mobile" minlength="11" maxlength="14"
                                                    placeholder="e.g. 08*********"
                                                    value="<?php echo $row2['mobile'] != '' ? $row2['mobile'] : '';  ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mt-1 mb-1">
                                                <div class="form-group">
                                                    <label for="address">Address<span id="star">*</span></label>
                                                    <input type="text" class="form-control" name="address" id="address"
                                                    value="<?php echo $row2['address'] != '' ? $row2['address'] : '';  ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mt-1 mb-1">
                                                <div class="form-group">
                                                    <label for="country">Country</label>
                                                    <input type="text" class="form-control" name="country" id="country"
                                                    value="<?php echo $row2['country'] != '' ? $row2['country'] : '';  ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mt-1 mb-1">
                                                <div class="form-group">
                                                    <label for="country">State</label>
                                                    <input type="text" class="form-control" name="state" id="state"
                                                    value="<?php echo $row2['state'] != '' ? $row2['state'] : '';  ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mt-1 mb-1">
                                                <div class="form-group">
                                                    <label for="country">City</label>
                                                    <input type="text" class="form-control" name="city" id="city"
                                                    value="<?php echo $row2['city'] != '' ? $row2['city'] : '';  ?>" required>
                                                </div>
                                            </div>
                                            <div class="submitsection">
                                                <button type="submit" class="btn btn-primary ml-3" 
                                                    name="SaveContact">
                                                    <i class="fa fa-user"></i> Save And Proceed
                                                </button>
                                            </div>     
                                        </div>
                                        <a  href="study.php" class="btn btn-primary btn-sm ml-2 mt-1"style="font-size: 15px; float: right">Next <i class="fa fa-arrow-right"></i></a>
                                        <a  href="index.php" class="btn btn-primary btn-sm mt-1"style="font-size: 15px; float: right"><i class="fa fa-arrow-left"></i> Previous</a>
                                    </form>
                                </div>
                                <!--==================END OF CONTACT INFORMATION FOR ================-->
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
            <!-- end container-fluid -->
        </div>
        <!-- page wrapper end -->

        <!-- Footer -->
        <?php include('includes/footer.php');    ?>
        <!-- End Footer -->
    

       