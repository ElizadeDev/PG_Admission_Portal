<?php include('base.php'); ?><?php $page_name = 'study';?>
                                <!---Tab panes for personal information-->
                                <!--==================END OF CONTACT INFORMATION FORM ================-->
                                <!----================Start OF PROPOSED EXPERIENCE===============-->
                                <div class="tab-pane container" id="course">
                                </br>
                                    <div style="background-color:#0f024a; color: white; text-align: center; padding: 0px; border-radius: 1px;">
                                        <h6>PROPOSED COURSE OF STUDY</h6>
                                    </div></br>
                                    <form method="POST">
                                        <div class="row mt-2">
                                            <div class="col-md-4 mt-1 mb-1">
                                                <div class="form-group">
                                                    <label for="prog">Prog Type<span id="star">*</span></label>
                                                    <select name="progtype"  id="progtype" class="form-control" required>
                                                        <option value="<?php echo $row3['type'] != '' ? $row3['type'] : 'select' ?>" disabled selected>
                                                        <?php echo $row3['type'] != '' ? $row3['type'] : 'select' ?></option>
                                                        <option value="PGD">PGD</option>
                                                        <option value="M.Sc">M.Sc</option>
                                                        <option value="M.Eng">M.Eng</option>
                                                        <option value="M.Phil">M.Phil</option>
                                                        <option value="Ph.D">Ph.D</option>
                                                        <option value="MBA">MBA</option>
                                                        <option value="MBA">LLM</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <!---This should be from db i.e dynamic-->
                                            <div class="col-md-4 mt-1 mb-1">
                                                <div class="form-group">
                                                    <label for="prog">Programme<span id="star">*</span></label>
                                                    <select name="prog"  id="prog" class="form-control" required>
                                                        <option value="<?php echo $row3['programme'] != '' ? $row3['programme'] : 'select' ?>" disabled selected>
                                                        <?php echo $row3['programme'] != '' ? $row3['programme'] : 'select' ?></option>
                                                        <?php 
                                                        while($result = $programme->fetch_assoc()){ ?>
                                                            <option value="<?php echo $result['programme']; ?>"><?php echo $result['programme']; ?></option>
                                                        <?php }?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mt-1 mb-1">
                                                <div class="form-group">
                                                    <label for="dept">Department<span id="star">*</span></label>
                                                    <select name="dept"  id="dept" class="form-control" required>
                                                        <?php include('includes/dept.php'); ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mt-1 mb-1">
                                                <div class="form-group">
                                                    <label for="aoc">Area of Specialization</label>
                                                    <input type="text" class="form-control" name="aoc" id="aoc"
                                                    value="<?php $val = $row3['specialty']; echo ($val == '') ? '' : $val;  ?> ">
                                                </div>
                                            </div>    
                                        </div>
                                        <div class="submitsection">
                                            <button type="submit" class="btn btn-primary ml-1" 
                                                name="SaveProposed">
                                                <i class="fa fa-user"></i> Save And Proceed
                                            </button>
                                        </div> 
                                        <a  href="kin.php" class="btn btn-primary btn-sm ml-2 mt-1" style="font-size: 15px; float: right">Next <i class="fa fa-arrow-right"></i></a>
                                        <a  href="contact.php" class="btn btn-primary btn-sm mt-1" style="font-size: 15px; float: right"><i class="fa fa-arrow-left"></i> Previous</a>
                                    </form>
                                </div>
                                <!----================END OF PROPOSED COURSE OF STUDY===============-->
                            </div>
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
    

    