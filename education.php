<?php include('base.php'); ?>
<?php $page_name = 'education'; ?>
                                <!---Tab panes for personal information-->
                                <!--==================END OF PROPOSED STUDY INFORMATION FORM ================-->
                                <!----================START OF EDUCATION HISTORY ==========-->
 								
                                <div class="tab-pane container" id="education">
                                </br>
                                    <div style="background-color:#0f024a; color: white; text-align: center; padding: 0px; border-radius: 1px;">
                                        <h6>EDUCATIONAL HISTORY</h6>
                                    </div>
                                    <div class="card">
                                        <div class="card-header"><h6 class="text-primary">Provide information about your past education(s) one after the other, starting from your most recent. (e.g M.sc, B.sc and O'Level )</h6></div>
								</div>
                                </br>
                                    <form method="POST" enctype="multipart/form-data">
                                        <div class="row mt-2">
                                            <div class="col-md-4 mt-1 mb-1">
                                                <div class="form-group">
                                                    <label for="college">School/College/University<span id="star">*</span></label>
                                                        <input type="text" class="form-control" placeholder="Name of School" name="college" id="col"
                                                        required>
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-4 mt-1 mb-1">
                                                <div class="form-group">
                                                    <label for="nation">Country<span id="star">*</span></label>
                                                    <input type="text" class="form-control" name="nation" id="nation"
                                                    required>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mt-1 mb-1">
                                                <div class="form-group">
                                                    <label for="state">State<span id="star">*</span></label>
                                                    <input type="text" class="form-control" name="state" id="state"
                                                    required>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mt-1 mb-1">
                                                <div class="form-group">
                                                    <label for="city">City<span id="star">*</span></label>
                                                    <input type="text" class="form-control" name="city" id="city"
                                                    required>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mt-1 mb-1">
                                                <div class="form-group">
                                                    <label for="enrollfrom">Enrolled From<span id="star">*</span></label>
                                                    <input type="date" class="form-control" name="enrollfrom" id="enrollfrom"
                                                    required>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mt-1 mb-1">
                                                <div class="form-group">
                                                    <label for="enrollto">Enroll To<span id="star">*</span></label>
                                                    <input type="date" class="form-control" name="enrollto" id="enrollto"
                                                   required>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mt-1 mb-1">
                                                <div class="form-group">
                                                    <label for="award">Degree<span id="star">*</span></label>
													<select class="form-control"  width="20px" height="20px" name="award" id="award">
													  <option selected> >> Select Degree Type >> </option>
													  <option value="Masters Degree">Masters Degree</option>
													  <option value="Bachelor Degree">Bachelor Degree</option>
													  <option value="Higher National Diploma">Higher National Diploma</option>
													  <option value="Post-Graduate Degree">Post-Graduate Degree</option>
													  <option value="O'Level">O'Level</option>
													</select>
                                                   <!-- <input type="text" class="form-control" name="award" id="award"
                                                    required>  -->
                                                </div>
                                            </div>
                                            <div class="col-md-4 mt-1 mb-1">
                                                <div class="form-group">
                                                    <label for="cert">Upload Certificate <span id="star">*</span> (less than 1MB, docx or pdf)</label>
                                                    <input type="file"  class="form-control-file border"
                                                     name="cert" id="cert" required>
                                                </div>
                                                
                                            </div>
                                        </div>
                                        <div class="submitsection">
                                            <button type="submit" class="btn btn-primary ml-1 mt-1 mb-3" 
                                                name="SaveEdu">
                                                <i class="fa fa-user"></i> Save And Upload Another Degree
                                            </button>
                                        </div> 
                                    </form>
                                    <!--================VIEW EDUCATION HISTORY --===================-->
                                
                            
                                    <div class="card">
                                        <div class="card-header"><h6 class="text-uppercase">Educational History Added</h6></div>
                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th>S/N</th>
                                                        <th>College/University</th>
                                                        <th>Country</th>
                                                        <th>State</th>
                                                        <th>City</th>
                                                        <th colspan="2"  style="text-align: center"><span>  Enrolled</span><br>
                                                        <span style="float:left">From</span><span style="float:right">To</span></th>
                                                        <th>Degree</th>
                                                        <th>Certificate</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                <?php  $i= 0; 
                                                while($rowedu = $education->fetch_assoc()){ $i++ ; ?>
                                                    <tr style="display: 
                                                       <?php if(($rowedu['college'] == '') || ($rowedu['enrollfrom'] == '') || ($rowedu['enrollto'] == '')){
                                                           echo 'none';
                                                       }else{ echo 'show'; }  ?>">
                                                    
                                                        <td><?php echo $i; ?></td>
                                                        <td><?php echo $rowedu['college'] != '' ? $rowedu['college'] : 'No data' ?></td>
                                                        <td><?php echo $rowedu['country'] != '' ? $rowedu['country'] : 'No data';?></td>
                                                        <td><?php echo $rowedu['state'] != '' ? $rowedu['state'] : 'No data';?></td>
                                                        <td><?php echo $rowedu['city'] != '' ? $rowedu['city'] : 'No data';?></td>
                                                        <td><?php echo $rowedu['enrollfrom']!= '' ? $rowedu['enrollfrom'] : 'No data'; ?></td>
                                                        <td><?php echo $rowedu['enrollto'] != '' ? $rowedu['enrollto'] : 'No data';?></td>
                                                        <td><?php echo $rowedu['degree'] != '' ? $rowedu['degree'] : 'No data';?></td>
                                                        <td><a href="uploads/certificates/<?php echo $rowedu['cert']?>">
                                                            <?php echo $rowedu['cert'] != '' ? 
                                                            '<span style="color:green">Download</span>' : '<a href="#">Null</a>'?></a>
                                                        </td>
                                                
                                                        <!--delete button should only show for a person that have data--> 
                                                        <td><form method="post">
                                                            <button class="btn-sm btn-danger" name="DeleteEdu" 
                                                                value="<?php echo $rowedu['sn']; ?>"> Delete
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
                                        <!-- <button type="button" class="btn btn-primary ml-2" 
                                            data-toggle="modal" data-target="#myModalEdu">
                                            <i class="fa fa-book"></i> Add More 
                                        </button> -->
                                        <a  href="nysc-upload.php" class="btn btn-primary btn-sm ml-2" style="font-size: 15px; float: right">Next <i class="fa fa-arrow-right"></i></a>
                                        <a  href="Kin.php" class="btn btn-primary btn-sm" style="font-size: 15px; float: right"><i class="fa fa-arrow-left"></i> Previous</a>
				                            
                                    </div>    
                                </div>
                                <!----================END OF EDUCATION HISTROY STUDY===============-->
                              
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
            <!-- end container-fluid -->
        </div>
        <!-- page wrapper end -->
  
    

        <!-- jQuery  -->
     <!---====ADD MORE EDUCATION  == ======= -->
                <!-- <form method="POST" enctype="multipart/form-data">
                    <div class="modal" id="myModalEdu">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                        
                                <div class="modal-header">
                                    <h4 class="modal-title">Add Education History</h4>
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                </div>
                           
                                <div class="modal-body">
                                    <div class="row mt-2">
                                        <div class="col-md-4 mt-1 mb-1">
                                            <div class="form-group">
                                                <label for="college">College/University<span id="star">*</span></label>
                                                    <input type="text" class="form-control" name="college" id="col"
                                                    required>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-4 mt-1 mb-1">
                                            <div class="form-group">
                                                <label for="nation">Country<span id="star">*</span></label>
                                                <input type="text" class="form-control" name="nation" id="nation"
                                                required>
                                            </div>
                                        </div>
                                        <div class="col-md-4 mt-1 mb-1">
                                            <div class="form-group">
                                                <label for="state">State<span id="star">*</span></label>
                                                <input type="text" class="form-control" name="state" id="state"
                                                required>
                                            </div>
                                        </div>
                                        <div class="col-md-4 mt-1 mb-1">
                                            <div class="form-group">
                                                <label for="city">City<span id="star">*</span></label>
                                                <input type="text" class="form-control" name="city" id="city"
                                                 required>
                                            </div>
                                        </div>
                                        <div class="col-md-4 mt-1 mb-1">
                                            <div class="form-group">
                                                <label for="enrollfrom">Enrolled From<span id="star">*</span></label>
                                                <input type="date" class="form-control" name="enrollfrom" id="enrollfrom" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4 mt-1 mb-1">
                                            <div class="form-group">
                                                <label for="enrollto">Enroll To<span id="star">*</span></label>
                                                <input type="date" class="form-control" name="enrollto" id="enrollto" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4 mt-1 mb-1">
                                            <div class="form-group">
                                                <label for="award">Degree<span id="star">*</span></label>
                                                <input type="text" class="form-control" name="award" id="award" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="submitsection">
                                        <button type="submit" class="btn btn-primary ml-2 mt-1" 
                                            name="SaveEdu">
                                            <i class="fa fa-user"></i> Save Educational History and Proceed
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form> -->
                <!----  =================END ADD MORE EDUCATION ============ --->
             

        <!-- Footer -->
        <?php include('includes/footer.php'); ?>
        <!-- End Footer -->