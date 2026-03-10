<?php include('base.php'); ?><?php $page_name = 'work'; ?>
                                <!---Tab panes for personal information-->
                                <!--==================END OF EDUCATIONAL  INFORMATION FORM ================-->
                                <!----================Start OF WORK EXPERIENCE===============-->
                                <div class="tab-pane container" id="work">
                                </br>
                                    <div style="background-color:#0f024a; color: white; text-align: center; padding: 0px; border-radius: 1px;">
                                        <h6>WORK EXPERIENCE</h6>
                                    </div></br>
                                    <form method="POST">
                                        <div class="row mt-2">
                                            <div class="col-md-6 mt-1 mb-1">
                                                <div class="form-group">
                                                    <label for="company">Company Name*</label>
                                                        <input type="text" class="form-control" name="company" id="company"
                                                        required>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mt-1 mb-1">
                                                <div class="form-group">
                                                    <label for="position">Position*</label>
                                                    <input type="text" class="form-control" name="position" id="position"
                                                    required>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mt-1 mb-1">
                                                <div class="form-group">
                                                    <label for="stdate">Start Date<span id="star">*</span></label>
                                                    <input type="date" class="form-control" name="stdate" id="stdate"
                                                  required>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mt-1 mb-1">
                                                <div class="form-group">
                                                    <label for="endate">End Date<span id="star">*</span></label>
                                                    <input type="date" class="form-control" name="endate" id="endate"
                                                   required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="submitsection">
                                            <button type="submit" class="btn btn-primary ml-1 mt-1 mb-3" 
                                                name="SaveWork">
                                                <i class="fa fa-user"></i> Save And Proceed
                                            </button>
                                            
                                        </div> 
                                    </form>
                                    <!--================VIEW EDUCATION HISTORY --===================-->
                                
                            
                                    <div class="card">
                                        <div class="card-header"><h6 class="text-uppercase">Work Experience Added</h6></div>
                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th>S/N</th>
                                                        <th>Company Name</th>
                                                        <th>Position</th>
                                                        <th>Start Date</th>
                                                        <th>End Date</th>
                                                        <th>Action</th>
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
                                               
                                                        <!--delete button should only show for a person that have data--> 
                                                        <td><form method="post">
                                                            <button class="btn-sm btn-danger" name="DeleteWork" 
                                                                value="<?php echo $rowork['sn']; ?>"> Delete
                                                            </button>
                                                        </form>
                                                        </td>
                                                    </tr>
                                                </tbody> <?php } ?>          
                                            </table>
                                        </div>
                                    </div>
                                    <!--================ END VIEW EDUCATION HISTORY --===================-->
                                    <div class="navigation mt-1">
                                        <button type="button" class="btn btn-primary" 
                                            data-toggle="modal" data-target="#myModalWork">
                                            <i class="fa fa-book"></i> Add More 
                                        </button>
                                        <a  href="additional.php" class="btn btn-primary btn-sm ml-2" style="font-size: 15px; float: right">Next <i class="fa fa-arrow-right"></i></a>
                                        <a  href="education.php" class="btn btn-primary btn-sm" style="font-size: 15px; float: right"><i class="fa fa-arrow-left"></i> Previous</a>
				                            
                                    </div>  

                                </div>
                                <!----================END OF WORK EXPERIENCE===============-->
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
            <!-- end container-fluid -->
        </div>
        <!-- page wrapper end -->
        <!---====ADD MORE WORK EXPERIENCE======= -->
        <form method="POST" enctype="multipart/form-data">
            <div class="modal" id="myModalWork">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <!-- Modal Header -->
                        <div class="modal-header">
                            <h4 class="modal-title">Add Work Experience</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <!-- Modal body -->
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6 mt-1 mb-1">
                                    <div class="form-group">
                                        <label for="company">Company Name*</label>
                                            <input type="text" class="form-control" name="company" id="company" required>
                                    </div>
                                </div>
                                <div class="col-md-6 mt-1 mb-1">
                                    <div class="form-group">
                                        <label for="position">Position*</label>
                                        <input type="text" class="form-control" name="position" id="position" required>
                                    </div>
                                </div>
                                <div class="col-md-6 mt-1 mb-1">
                                    <div class="form-group">
                                        <label for="stdate">Start Date<span id="star">*</span></label>
                                        <input type="date" class="form-control" name="stdate" id="stdate" required>
                                    </div>
                                </div>
                                <div class="col-md-6 mt-1 mb-1">
                                    <div class="form-group">
                                        <label for="endate">End Date<span id="star">*</span></label>
                                        <input type="date" class="form-control" name="endate" id="endate" required>
                                    </div>
                                </div>
                            </div>
                            <div class="submitsection">
                                <button type="submit" class="btn btn-primary ml-2 mt-1" 
                                    name="SaveWork">
                                    <i class="fa fa-user"></i> Save And Proceed
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <!----  =================END ADD MOREWORK EXPERIENCE ============ --->

        <!-- Footer -->
        <?php include('includes/footer.php'); ?>
        <!-- End Footer -->
