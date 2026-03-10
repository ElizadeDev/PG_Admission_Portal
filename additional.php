<?php include('base.php'); ?><?php $page_name = 'additional' ; ?>
                                <!---Tab panes for personal information-->
                                <!--==================END OF PROPOSED Work INFORMATION FORM ================-->
                                <!----================Start OF KIN INFORMATION===============-->
                                <div class="tab-pane container" id="kin">
                                </br>
                                    <div style="background-color:#0f024a; color: white; text-align: center; padding: 0px; border-radius: 1px;">
                                        <h6>REFEREE INFORMATION /ADDITIONAL INFORMATION</h6>
                                    </div></br>
                                    <h6>Name three persons to whom reference may be made (<i>at least one of these should be one of your teachers from the
                                    most recent degree obtained</i>)</h6>   
                                    <div class="card-header text-white" style="background-color: #1f0844"><h6 class="text-uppercase" >
                                      Supply Referee 1 information</h6>
                                    </div>                                 
                                    <form method="POST">
                                        <div class="row mt-2">
                                            <div class="col-md-6 mt-1 mb-1">
                                                <div class="form-group">
                                                    <label for="name">Name<span id="star">*</span></label>
                                                    <input type="text" class="form-control" name="name" id="name"
                                                    value="<?php echo ($row7['name'] != '') ? $row7['name'] : '' ; ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-1">
                                                <div class="form-group">
                                                    <label for="position">Position/Rank<span id="star">*</span></label>
                                                    <input type="text" class="form-control" name="position" id="position" 
                                                    value="<?php echo ($row7['position'] != '') ? $row7['position'] : '' ; ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-1">
                                                <div class="form-group">
                                                    <label for="address">Address</label>
                                                    <input type="text" class="form-control" name="address" id="address" 
                                                    value="<?php echo ($row7['address'] != '') ? $row7['address'] : '' ; ?>" >
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-1">
                                                <div class="form-group">
                                                    <label for="phone">Phone<span id="star">*</span></label>
                                                    <input type="text" class="form-control" name="phone" id="phone"
                                                    minlength="11" maxlength="15" 
                                                    value="<?php echo ($row7['phone'] != '') ? $row7['phone'] : '' ; ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-1">
                                                <div class="form-group">
                                                    <label for="email">Email<span id="star">*</span></label>
                                                    <input type="text" class="form-control" name="email" id="email" 
                                                    value="<?php echo ($row7['email'] != '') ? $row7['email'] : '' ; ?>" required>
                                                </div>
                                            </div>
                                        </div>
                                    
                                        <!--================SECOND REFEREE COLUMN===========================================-->
                                        <div class="card-header text-white" style="background-color: #1f0844"><h6 class="text-uppercase" >
                                           Supply Referee 2 information</h6>
                                        </div>
                                        <div class="row mt-2">
                                            <div class="col-md-6 mb-1">
                                                <div class="form-group">
                                                    <label for="name2">Name<span id="star">*</span></label>
                                                    <input type="text" class="form-control" name="name2" id="name2" 
                                                    value="<?php echo ($row7['name2'] != '') ? $row7['name2'] : '' ; ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-1">
                                                <div class="form-group">
                                                    <label for="position2">Position/Rank<span id="star">*</span></label>
                                                    <input type="text" class="form-control" name="position2" id="position2" 
                                                    value="<?php echo ($row7['position2'] != '') ? $row7['position2'] : '' ; ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-1">
                                                <div class="form-group">
                                                    <label for="address2">Address</label>
                                                    <input type="text" class="form-control" name="address2" id="address2"
                                                    value="<?php echo ($row7['address2'] != '') ? $row7['address2'] : '' ; ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-1">
                                                <div class="form-group">
                                                    <label for="phone2">Phone<span id="star">*</span></label>
                                                    <input type="text" class="form-control" name="phone2" id="phone2" 
                                                    minlength="11" maxlength="15" required
                                                    value="<?php echo ($row7['phone2'] != '') ? $row7['phone2'] : '' ; ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-1">
                                                <div class="form-group">
                                                    <label for="email2">Email<span id="star">*</span></label>
                                                    <input type="text" class="form-control" name="email2" id="email2"
                                                    value="<?php echo ($row7['email2'] != '') ? $row7['email2'] : '' ; ?>" required>
                                                </div>
                                            </div>
                                        </div>
                                        <!--================ END OF SECOND REFEREE COLUMN===========================================-->
                                        <!--================    THRID REFEREE COLUMN================================================-->
                                        <div class="card-header text-white" style="background-color: #1f0844"><h6 class="text-uppercase" >
                                           Supply Referee 3 information</h6>
                                        </div>
                                        <div class="row mt-2">
                                            <div class="col-md-6 mb-1">
                                                <div class="form-group">
                                                    <label for="name3">Name<span id="star">*</span></label>
                                                    <input type="text" class="form-control" name="name3" id="name3" 
                                                    value="<?php echo ($row7['name3'] != '') ? $row7['name3'] : '' ; ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-1">
                                                <div class="form-group">
                                                    <label for="position3">Position/Rank<span id="star">*</span></label>
                                                    <input type="text" class="form-control" name="position3" id="position3" 
                                                    value="<?php echo ($row7['position3'] != '') ? $row7['position3'] : '' ; ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-1">
                                                <div class="form-group">
                                                    <label for="address3">Address</label>
                                                    <input type="text" class="form-control" name="address3" id="address3" 
                                                    value="<?php echo ($row7['address3'] != '') ? $row7['address3'] : '' ; ?>" >
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-1">
                                                <div class="form-group">
                                                    <label for="phone3">Phone<span id="star">*</span></label>
                                                    <input type="text" class="form-control" name="phone3" id="phone3" 
                                                    minlength="11" maxlength="15" 
                                                    value="<?php echo ($row7['phone3'] != '') ? $row7['phone3'] : '' ; ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-1">
                                                <div class="form-group">
                                                    <label for="email3">Email<span id="star">*</span></label>
                                                    <input type="text" class="form-control" name="email3" id="email3"
                                                    value="<?php echo ($row7['email3'] != '') ? $row7['email3'] : '' ; ?>" required>
                                                </div>
                                            </div>
                                             <!--======== END OF THRID REFEREE COLUMN================================================-->
                                             <br /><br /> <br /><br /><br /><br />
                                             <div class=" col-md-12">
                                                <div class="card-header"><h6 class="text-primary">Other Relevant Information</h6></div>
								            </div>
                                            <br /><br /><br /><br />
                                            <div class="col-md-12 mb-1">
                                                <div class="form-group">
                                                    <label for="dismiss">Have you ever been dismissed from a school? if yes, explain.</label>
                                                    <input type="text" class="form-control" name="dismiss" id="dismiss"
                                                    value="<?php echo ($row7['dismiss'] != '') ? $row7['dismiss'] : '' ; ?>" >
                                                </div>
                                            </div>
                                            <div class="col-md-12 mb-1">
                                                <div class="form-group">
                                                    <label for="crime">Have you ever been convicted of a crime? If so, explain. </label>
                                                    <input type="text" class="form-control" name="crime" id="crime"
                                                    value="<?php echo ($row7['crime'] != '') ? $row7['crime'] : '' ; ?>" >
                                                </div>
                                            </div>
                                            <div class="col-md-12 mb-1">
                                                <div class="form-group">
                                                    <label for="addition">Give any other information which you consider relevant to 
                                                      this application including honours and awards </label>
                                                    <input type="text" class="form-control" name="addition" id="addition"
                                                    value="<?php echo ($row7['addition'] != '') ? $row7['addition'] : '' ; ?>" >
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-12 mb-1">
                                                <div class="card-header text-white" style="background-color: #1f0844"><h6 class="text-uppercase" >
                                                    Attestation</h6>
                                                </div>
                                                <div class="form-group form-check mt-2">
                                                    <label class="form-check-label">
                                                    <input class="form-check-input" name="attest" type="checkbox" required>I attest that the above information is true and accurate knowing fully well that false declaration and misrepresentation of facts
                                                     can lead to disqualification of my admission at any point in time in the course of my studentship
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="submitsection">
                                            <button type="submit" class="btn btn-primary ml-1" 
                                                name="SaveReferees">
                                                <i class="fa fa-user"></i> Save And Proceed
                                            </button>
                                        </div> 
                                        <a  href="statement.php" class="btn btn-primary btn-sm ml-2 mt-1"class="ml-2" 
                                           style="font-size: 15px; float: right">Next <i class="fa fa-arrow-right"></i></a>
                                        <a  href="work.php" class="btn btn-primary btn-sm mt-1" style="font-size: 15px; float: right">
                                           <i class="fa fa-arrow-left"></i> Previous
                                        </a>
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
    

     