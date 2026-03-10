<?php include('base.php'); ?><?php $page_name = 'statement' ; ?>
                                <!---Tab panes for personal information-->
                                <!--==================END OF REFEREE INFORMATION FORM ================-->
                                <!----================Start OF Statement INFORMATION===============-->
                                </br>
                                    <div style="background-color:#0f024a; color: white; text-align: center; padding: 0px; border-radius: 1px;">
                                        <h6>STATEMENT OF PURPOSE</h6>
                                    </div>
                                <h5 Class="text-primary">This is required for Masters Programme Only!!</h5></br>
                                <h6>Follow the steps below: </h6>
                                <p><b>Step 1: Download the attached template below for composition. </b></p>
                                <a class="btn btn-primary mb-2  waves-effect waves-light" a href="downloads/statement.docx" download>
                                            <i class="fa fa-download"></i > Download Template</a></br></br>
                                <p><b>Step 2: Using the template downloaded above, Compose your essay and upload it as a document for submission. </b></p>
                                <form method="POST" enctype="multipart/form-data">
                                    <div class="form-group">
                                        <label for="statment">Upload Statement of Purpose <span id="star">*</span></label>
                                        <input type="file"  class="form-control-file border"
                                            name="statement" id="statement" required>
                                        <small style="color: red">Document uploaded should be less than 1MB</small>
                                    </div>
                                    <button type="submit" class="btn btn-primary ml-1 mt-1 mb-3" 
                                        name="SaveStatement">
                                        <i class="fa fa-user"></i> Save And Proceed
                                    </button>
                                </form>
                                <!----================END OF Statement INFORMATION===============-->
                                <a  href="complete.php" class="btn btn-primary btn-sm ml-2 mt-1"class="ml-2" 
                                    style="font-size: 15px; float: right">Next <i class="fa fa-arrow-right"></i></a>
                                <a  href="additional.php" class="btn btn-primary btn-sm mt-1" style="font-size: 15px; float: right">
                                    <i class="fa fa-arrow-left"></i> Previous
                                </a>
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
    

     