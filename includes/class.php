<?php require_once 'vendor/autoload.php'; //required email function

	class Profile
	{
		/* Class constructor */
		public function __construct()   //dependency Injection ...equivalent in asp.net core environment
		{
			global $report, $count;
			if(array_key_exists('RegisterUser', $_POST)) { $this->RegisterUser(); }
			elseif(array_key_exists('LoginUser', $_POST)) { $this->LoginUser(); }
			elseif(array_key_exists('SavePersonal', $_POST)) { $this->SavePersonal(); }
			elseif(array_key_exists('SaveContact', $_POST)) { $this->SaveContact(); }
			elseif(array_key_exists('SaveProposed', $_POST)) { $this->SaveProposed(); }
			elseif(array_key_exists('SaveKinInfo', $_POST)) { $this->SaveKinInfo(); }
			elseif(array_key_exists('SaveEdu', $_POST)) { $this->SaveEdu(); }
			elseif(array_key_exists('SaveNysc', $_POST)) { $this->SaveNysc(); }
			elseif(array_key_exists('SaveWork', $_POST)) { $this->SaveWork(); }
			elseif(array_key_exists('SaveReferees', $_POST)) { $this->SaveReferees(); }
			elseif(array_key_exists('SaveStatement', $_POST)) { $this->SaveStatement(); }
			elseif(array_key_exists('FinalSubmission', $_POST)) { $this->FinalSubmission(); }
			elseif(array_key_exists('AddPayment', $_POST)) { $this->AddPayment(); }
			elseif(array_key_exists('AddProgramme', $_POST)) { $this->AddProgramme(); }
			elseif(array_key_exists('UpdatePicture', $_POST)) { $this->UpdatePicture(); }
			elseif(array_key_exists('DeletePay', $_POST)) { $this->DeletePay(); }
			elseif(array_key_exists('DeleteProg', $_POST)) { $this->DeleteProg(); }
			elseif(array_key_exists('DeleteNysc', $_POST)) { $this->DeleteNysc(); }
			elseif(array_key_exists('DeleteEdu', $_POST)) { $this->DeleteEdu(); }
			elseif(array_key_exists('DeleteWork', $_POST)) { $this->DeleteWork(); }
			elseif(array_key_exists('EditApplicant', $_POST)) { $this->EditApplicant(); }
			elseif(array_key_exists('RefereeSave', $_POST)) { $this->RefereeSave(); }
			elseif(array_key_exists('MakePayment', $_POST)) { $this->MakePayment(); }
			elseif (isset($_GET['verifyEmail'])){ $this->activateAccount(); }
			elseif(array_key_exists('sendToAllApplicant', $_POST)) { $this->sendToAllApplicant(); }

        }
        
		public function win_hash($length)
		{
			return substr(str_shuffle(str_repeat('123456789', $length)), 0, $length);
		}

        public function retainData($table, $col, $val)
		{
			global $db;
			$sql = $db->query("SELECT * FROM $table WHERE $col='$val'") or die (mysqli_error());
			$row = mysqli_fetch_assoc($sql);
			return $row;
		}
		public function checkExtension($end){
			$array = array('jpg','jpeg','gif','png');
	
			if(in_array($end,$array)){
				return true;
			}
			else { return false; }
		}
		public function checkExtension2($end){
			$array = array('docs', 'docx', 'pdf');
			if(in_array($end, $array)){
				return true;
			}
			else{ return false; }
		}
		public function checkSize($image_size){
			if($image_size <= 1048576){
				return true;
			}
			else{
				return false;
			}
		}
		public function checkSize2($doc_size){
			if($doc_size <= 1048576){ return true; }
			else{ return false;}
		}

		public function UpdatePicture()
		{
			global $db, $report, $count;

			$id = $_SESSION['user_id'];
			$image_name = $_FILES['photo']['name'];
			$image_loc = $_FILES['photo']['tmp_name'];
			$image_type = $_FILES['photo']['type'];
			$image_size = $_FILES['photo']['size'];
			$target = "uploads/".basename($image_name);

			$ext = explode('.', $image_name);
			$end = strtolower(end($ext));
			//print_r($end); exit;
			if ($this->checkExtension($end)) {
				if ($this->checkSize($image_size)) {
					$sql = $db->query("UPDATE user SET photo = '$image_name' WHERE id='$id'");
					move_uploaded_file($image_loc, $target);
					$report .= 'Photo Successfully Uploaded';

				}else {
					$count = 1;
					$report .= 'Image Size Must Not Be More than 1MB';
				}
			} else {
				$count = 1;
				$report .= 'Image Must Be In Jpg,Jpeg, or Png Format only';
			}
			return; 
		}
	
		public function FinalSubmission()
		{
			global $db, $report, $count;
			$id = $this->Uid();
			//set the status to 1
			//Check for required fields before Final submission..
			$row = $this->retainData('user', 'id', $id); 
			$row2 = $this->retainData('contact', 'id', $id);  
			$row3 = $this->retainData('study', 'id', $id);  
			$row4 = $this->retainData('relation', 'id', $id);  
			// $row5 = $this->retainData('education', 'id', $id);  
			// $row6 = $this->retainData('work', 'id', $id);  
			$row7 = $this->retainData('referees', 'id', $id);
			//check for required fields 

			if(empty($row['photo'])){
				$report = 'Please upload a profile pics not less than 1MB  <a href="index.php">Click here to update</a>';
				$count = 1;
			}
			elseif(empty($row['nationality']) || empty($row['state'])){
				$report = 'Please enter your country and state information <a href="index.php">Click here to update</a>';
				$count = 1;
			} 
            
			elseif(empty($row2['address']) || empty($row2['mobile'])){
				$report = 'Please enter your address and contact phone information <a href="contact.php">Click here to update</a>';
				$count = 1;
			}

			elseif(empty($row3['type'])){
				$report = 'Please enter all your proposed of study information <a href="study.php">Click here to update</a>';
				$count = 1;
			}
            elseif(empty($row4['surname'])){
				$report = 'Please enter your next of kin information <a href="kin.php">Click here to update</a>';
				$count = 1;
			}
            // elseif(empty($row5['college'])){
			// 	$report = 'Please enter your education history information <a href="education.php">Click here to update</a>';
			// 	$count = 1;
			// }
			// elseif(empty($row6['company'])){
			// 	$report = 'Please enter your company information <a href="work.php">Click here to update</a>';
			// 	$count = 1;
			// }
			elseif(empty($row7['name'])){
				$report = 'Please enter your Referee information <a href="additional.php">Click here to update</a>';
				$count = 1;
			}
            elseif(empty($count)){
				$lockuser = $db->query("UPDATE user SET status=1 WHERE id='$id'");
			    header('location: proceed.php');
			}
			return;
		}
		public function RefereeSave()
		{
			global $db, $report, $count;

			
			//the email and id will be gotten from the GET request ..
		    $applicantID = strtolower($this->sanitize(trim($_POST['applicantID'])));
		    $refemail = strtolower($this->sanitize(trim($_POST['refemail'])));
		    if(empty($applicantID) || (empty($refemail))){
		    	$report = "Sorry, This page cannot be accessed!! Please Contact Elizade ICT Unit ";
		        $count = 1;
		        header("location: login.php");
		    }
		    else
		    {
	    		$capacity = strtolower($this->sanitize(trim($_POST['capacity'])));
				$degree = strtolower($this->sanitize(trim($_POST['degree'])));
				$emotion = strtolower($this->sanitize(trim($_POST['emotion'])));
				$dis = strtolower($this->sanitize(trim($_POST['dis'])));
				$intellect = strtolower($this->sanitize(trim($_POST['intellect'])));
				$pursueStudy = strtolower($this->sanitize(trim($_POST['pursueStudy'])));
				$grasp = strtolower($this->sanitize(trim($_POST['grasp'])));
				$creativity = strtolower($this->sanitize(trim($_POST['creativity'])));
				$math = strtolower($this->sanitize(trim($_POST['mathThought'])));
				$expression = strtolower($this->sanitize(trim($_POST['expression'])));
				$goals = strtolower($this->sanitize(trim($_POST['goals'])));
				$thought = strtolower($this->sanitize(trim($_POST['thought'])));
				$work = strtolower($this->sanitize(trim($_POST['work'])));
				$recommend = strtolower($this->sanitize(trim($_POST['recommend'])));
				$others = strtolower($this->sanitize(trim($_POST['others'])));

	            
	            $ctime = time();

	             //print_r($_POST); exit;
	            //insert into the database ..
	             $db->query("INSERT INTO refereeform (applicantID, refemail, capacity, degree, emotion, distinctive, intellect,
	            	pursueStudy, grasp, creativity, mathThought, expression, goals, thought, work, recommend, others,
	            	ctime) VALUES('$applicantID', '$refemail', '$capacity', '$degree', '$emotion', '$dis', '$intellect', '$pursueStudy',
	            	'$grasp', '$creativity', '$math', '$expression', '$goals', '$thought', '$work', '$recommend', '$others', '$ctime' )")
	             or die("Connection Error");
				
	            $report = "Form Submitted Successfully";
		    }

		}
		public function SaveContact()
		{
			global $db, $report; 
            
            $id = $this->Uid(); //session id 
			$email = strtolower($this->sanitize(trim($_POST['email'])));
        	$mobile = $this->sanitize($_POST['mobile']);
			$address = strtolower($this->sanitize(trim($_POST['address'])));
			$country = strtolower($this->sanitize(trim($_POST['country'])));
			$state = strtolower($this->sanitize(trim($_POST['state'])));
        	$city = strtolower($this->sanitize(trim($_POST['city'])));
			//print_r ($_POST);
			//store the data in the database ...run an update statment...pob='$pob',
			if(!is_numeric($mobile)){
				$report = 'Please enter a valid number';
				$count = 1;
			}
			$contact = $db->query("UPDATE contact SET email='$email', mobile='$mobile', 
				 city='$city', state='$state', country='$country', address='$address' WHERE id='$id'");
			if($contact){
				$_SESSION['report3'] = "Contact Information is Saved Successfully! Fill in study details";
				header('location: study.php');
			}
			return ;
		}

		public function SavePersonal()
		{
			global $db, $report, $count;
			// Format request data..
			$id = $this->Uid();
			$title = $this->sanitize(trim($_POST['title']));
			$surname = $this->sanitize(trim($_POST['surname']));
			$firstname = $this->sanitize(trim($_POST['firstname']));
			$lastname = $this->sanitize(trim($_POST['lastname']));
			$marital = $this->sanitize(trim($_POST['marital']));
			$maidename = $this->sanitize(trim($_POST['maidename']));
			$phone = $this->sanitize($_POST['phone']);
			$sex = $this->sanitize(trim($_POST['sex']));
			$address = $this->sanitize(trim($_POST['address']));
			$nation = $this->sanitize(trim($_POST['nation']));
			$state = $this->sanitize(trim($_POST['state']));
			$lga = $this->sanitize(trim($_POST['lga']));
			$city = $this->sanitize(trim($_POST['city']));
			$religion = $this->sanitize(trim($_POST['religion']));
			$dob = strtolower($this->sanitize(trim($_POST['dob'])));

			if (!is_numeric($phone)) {
				$report = 'Please enter a valid phone number';
				$count = 1;
				return;
			}

			$image_name = $_FILES['photo']['name'];
			$image_loc = $_FILES['photo']['tmp_name'];
			$image_type = $_FILES['photo']['type'];
			$image_size = $_FILES['photo']['size'];

			// Generate a unique file name
			$ext = pathinfo($image_name, PATHINFO_EXTENSION);
			$unique_image_name = $this->sanitize($surname . '_' . $firstname . '_' . uniqid() . '.' . $ext);
			$target = "uploads/" . basename($unique_image_name);

			// Validate image file
			if ($this->checkExtension($ext)) {
				if ($this->checkSize($image_size)) {
					if (move_uploaded_file($image_loc, $target)) {
						// Update user information with the new file name
						$sql = $db->query("UPDATE user SET surname='$surname', firstname='$firstname', 
							lastname='$lastname', phone='$phone', marital='$marital', maidename='$maidename', sex='$sex', title='$title', 
							religion='$religion', dob='$dob', nationality='$nation', state='$state', lga='$lga', city='$city',
							address='$address', photo='$unique_image_name' WHERE id='$id'") or die(mysqli_error($db));

						// Update contact information
						$sql = $db->query("UPDATE contact SET address='$address', state='$state', city='$city',
							mobile='$phone' WHERE id='$id'") or die(mysqli_error($db));

						$report .= 'Personal Information Saved Successfully! Fill in contact details';
						header('location: contact.php');
						exit;  // Ensure the script stops executing after redirection
					} else {
						$count = 1;
						$report .= 'Failed to upload the image. Please try again.';
					}
				} else {
					$count = 1;
					$report .= 'Image Size Must Not Be More than 1MB';
				}
			} else {
				$count = 1;
				$report .= 'Image Must Be In Jpg, Jpeg, or Png Format only';
			}
			return;
		}

        
        public function SaveProposed()
        {
        	global $db, $report, $count;
        	//format request data..
			$id = $this->Uid();
        	$prog = strtolower($this->sanitize(trim($_POST['prog'])));
			$type = strtolower($this->sanitize(trim($_POST['progtype'])));
        	$dept = strtolower($this->sanitize(trim($_POST['dept'])));
        	$aoc = strtolower($this->sanitize(trim($_POST['aoc'])));

        	//print_r($id); exit;
			//store the data in the database ...run an update statment...pob='$pob',
			$updatestudy = $db->query("UPDATE study SET specialty='$aoc', dept='$dept', type='$type',
				programme='$prog' WHERE id='$id'") or die(mysqli_error());
				if($updatestudy){
				    $_SESSION['report3'] = 'Proposed Course of Study Saved Successfully! Fill in kin details';
					header('location: kin.php');
				}
			return;
        }
        public function SaveKinInfo()
        {
        	global $db, $report, $count;
        	//format request data..
			$id = $this->Uid();
			$surname = strtolower($this->sanitize(trim($_POST['surname'])));
        	$firstname = strtolower($this->sanitize(trim($_POST['firstname'])));
        	$lastname = strtolower($this->sanitize(trim($_POST['lastname'])));
        	$address = strtolower($this->sanitize(trim($_POST['address'])));
        	$nation = strtolower($this->sanitize(trim($_POST['nation'])));
			$state = strtolower($this->sanitize(trim($_POST['state'])));
        	$city = strtolower($this->sanitize(trim($_POST['city'])));
			$phone = strtolower($this->sanitize(trim($_POST['phone'])));
        	//print_r($_POST); exit;
			//store the data in the database ...run an update statment...
			$updaterelation = $db->query("UPDATE relation SET surname='$surname', firstname='$firstname', lastname='$lastname',
				address='$address', phone='$phone', country='$nation', state='$state', city='$city' WHERE id='$id'") or die(mysqli_error());
				if($updaterelation){
					$report = 'Next of Kin Information Saved Successfully! Click the next tab';
					header('location: education.php');
				}
			return; 
        }
		
		public function SaveNysc()
		{
			global $db, $report, $count;
			
			// Format request data
			$id = $this->Uid();
			$degree = strtolower($this->sanitize(trim($_POST['degree'])));
			
			$doc_name = $_FILES['cert']['name'];
			$doc_loc = $_FILES['cert']['tmp_name'];
			$doc_size = $_FILES['cert']['size'];
			
			// Generate a unique file name
			$ext = pathinfo($doc_name, PATHINFO_EXTENSION);
			$unique_doc_name = $this->sanitize('nysc_' . uniqid() . '.' . $ext);
			$target = "uploads/nysc/" . basename($unique_doc_name);

			// Validate file extension
			if ($this->checkExtension2($ext)) {
				// Validate file size
				if ($this->checkSize2($doc_size)) {
					// Attempt to move the uploaded file
					if (move_uploaded_file($doc_loc, $target)) {
						// Insert data into the database
						$nysc = $db->query("INSERT INTO nysc(id, degree, cert) VALUES('$id', '$degree', '$unique_doc_name')")
						or die('Cannot connect to server');
						
						$report = 'NYSC Uploaded Successfully! View information added below';
					} else {
						$count = 1;
						$report .= 'Failed to upload the certificate. Please try again.';
					}
				} else {
					$count = 1;
					$report .= 'Certificate Size Must Not Be More than 1MB';
				}
			} else {
				$count = 1;
				$report .= 'Certificate must be in doc, docx, or pdf format only';
			}
			return; 
		}


		public function SaveEdu()
		{
			global $db, $report, $count;
			// Format request data..
			$id = $this->Uid();
			$college = strtolower($this->sanitize(trim($_POST['college'])));
			$nation = strtolower($this->sanitize(trim($_POST['nation'])));
			$state = strtolower($this->sanitize(trim($_POST['state'])));
			$city = strtolower($this->sanitize(trim($_POST['city'])));
			$enrollfrom = strtolower($this->sanitize(trim($_POST['enrollfrom'])));
			$enrollto = strtolower($this->sanitize(trim($_POST['enrollto'])));
			$degree = strtolower($this->sanitize(trim($_POST['award'])));

			$doc_name = $_FILES['cert']['name'];
			$doc_loc = $_FILES['cert']['tmp_name'];
			$doc_size = $_FILES['cert']['size'];

			// Generate a unique file name
			$ext = pathinfo($doc_name, PATHINFO_EXTENSION);
			$unique_doc_name = $this->sanitize($college . '_' . uniqid() . '.' . $ext);
			$target = "uploads/certificates/" . basename($unique_doc_name);

			// Validate file extension
			if ($this->checkExtension2($ext)) {
				// Validate file size
				if ($this->checkSize2($doc_size)) {
					// Attempt to move the uploaded file
					if (move_uploaded_file($doc_loc, $target)) {
						// Insert data into the database
						$education = $db->query("INSERT INTO education(id, college, country, state, city, enrollfrom, enrollto, degree, cert)
						VALUES('$id', '$college', '$nation', '$state', '$city', '$enrollfrom', '$enrollto', '$degree', '$unique_doc_name')") 
						or die('Cannot Connect to Server');

						$report = 'Education Saved Successfully! View information added below';
					} else {
						$count = 1;
						$report .= 'Failed to upload the document. Please try again.';
					}
				} else {
					$count = 1;
					$report .= 'Document Size Must Not Be More than 1MB';
				}
			} else {
				$count = 1;
				$report .= 'Document must be in doc, docx, or pdf format only';
			}
			return;
		}

		public function SaveStatement()
		{
			global $db, $report, $count;
			
			$id = $this->Uid();
			
			$doc_name = $_FILES['statement']['name']; 
			$doc_loc = $_FILES['statement']['tmp_name'];
			$doc_size = $_FILES['statement']['size']; 
			
			// Generate a unique file name
			$ext = pathinfo($doc_name, PATHINFO_EXTENSION);
			$unique_doc_name = $this->sanitize('purpose_' . $id . '_' . uniqid() . '.' . $ext);
			$target = "uploads/purpose/" . basename($unique_doc_name);

			// Validate file extension
			if ($this->checkExtension2($ext)) {
				// Validate file size
				if ($this->checkSize2($doc_size)) {
					// Attempt to move the uploaded file
					if (move_uploaded_file($doc_loc, $target)) {
						// Update the database
						$db->query("UPDATE referees SET purpose='$unique_doc_name' WHERE id='$id'")
						or die('Cannot connect to server');
						
						$report = 'Statement of Purpose Successfully Uploaded.';
					} else {
						$count = 1;
						$report .= 'Failed to upload the document. Please try again.';
					}
				} else {
					$count = 1;
					$report .= 'Document Size Must Not Be More than 1MB';
				}
			} else {
				$count = 1;
				$report .= 'Document must be in doc, docx, or pdf format only';
			}
			return; 
		}

		// public function SaveStatement()
		// {

		// 	global $db, $report;
		// 	$id = $this->Uid();
		// 	$doc_name = $_FILES['statement']['name']; 
		// 	$doc_loc = $_FILES['statement']['tmp_name'];
		// 	$doc_size = $_FILES['statement']['size']; 
		// 	$target = "uploads/purpose/".basename($doc_name);

		// 	$ext = explode('.', $doc_name);
		// 	$end = strtolower(end($ext));
		// 	if ($this->checkExtension2($end)) {
		// 		if ($this->checkSize2($doc_size)) {
		// 			$db->query("UPDATE referees SET purpose='$doc_name' WHERE id='$id'");
		// 			$report  = 'Statement of Purpose Successfully Uploaded.';
		// 			move_uploaded_file($doc_loc, $target);
		// 		}else {
		// 			$count = 1;
		// 			$report .= 'Document Size Must Not Be More than 1MB';
		// 		}
		// 	} else {
		// 		$count = 1;
		// 		$report .= 'Document must be in docs, docx or pdf Format only';
		// 	}
		// 	return; 
		// }
        public function SaveWork()
        {
        	global $db, $report, $count;

        	//format request data..
            $id = $this->Uid();
			$company = strtolower($this->sanitize(trim($_POST['company'])));
        	$position = strtolower($this->sanitize(trim($_POST['position'])));
        	$stdate = strtolower($this->sanitize(trim($_POST['stdate'])));
        	$endate = strtolower($this->sanitize(trim($_POST['endate'])));
			//$cert = strtolower($this->sanitize(trim($_POST['cert'])));
        	//print_r($_POST); 
			//we will insert because we can have more than schools to add.
			$work = $db->query("INSERT INTO work(id, company, position, startdate, endate)
			VALUES('$id', '$company', '$position', '$stdate', '$endate')") or die('Cannot Connect to Server');
			 if($work){
				 $report = 'Work Experience Saved Successfully! View information added below';
			 }
			return; 
        }
		public function SaveReferees()
		{
			global $db, $report, $count;
			
			$id=$this->Uid();
			$name = strtolower($this->sanitize(trim($_POST['name'])));
			$position = strtolower($this->sanitize(trim($_POST['position'])));
			$address = strtolower($this->sanitize(trim($_POST['address'])));
			$phone = strtolower($this->sanitize(trim($_POST['phone'])));
			$email = strtolower($this->sanitize(trim($_POST['email'])));
			$name2 = strtolower($this->sanitize(trim($_POST['name2'])));
			$position2 = strtolower($this->sanitize(trim($_POST['position2'])));
			$address2 = strtolower($this->sanitize(trim($_POST['address2'])));
			$phone2 = strtolower($this->sanitize(trim($_POST['phone2'])));
			$email2 = strtolower($this->sanitize(trim($_POST['email2'])));
			$name3 = strtolower($this->sanitize(trim($_POST['name3'])));
			$position3 = strtolower($this->sanitize(trim($_POST['position3'])));
			$address3 = strtolower($this->sanitize(trim($_POST['address3'])));
			$phone3 = strtolower($this->sanitize(trim($_POST['phone3'])));
			$email3 = strtolower($this->sanitize(trim($_POST['email3'])));
			$dismiss = strtolower($this->sanitize(trim($_POST['dismiss'])));
			$crime = strtolower($this->sanitize(trim($_POST['crime'])));
			$addition = strtolower($this->sanitize(trim($_POST['addition'])));
			$attest = strtolower($this->sanitize(trim($_POST['attest'])));

			//check for empty fields submission and display alert information 
			if(empty($name) || empty($name2) || empty($name3) || empty($position)){
				$report = 'This field are compulsory';
				$count = 1; 
			}

            $referees = $db->query("UPDATE referees SET name='$name', position='$position', address='$address', phone='$phone',
			 email='$email', name2='$name2', position2='$position2', address2='$address2', phone2='$phone2', email2='$email2',
			 name3='$name3', position3='$position3', address3='$address3', phone3='$phone3', email3='$email3', dismiss='$dismiss',
			 crime='$crime', addition ='$addition', attest='$attest' WHERE id='$id'") or die('Cannot Connect to Server');
			 //Give a report message that the update was save successfully..
			//send emails to the three referees to fill refree form 
           $surname = $this->selectColumn('surname');
           $firstname = $this->selectColumn('firstname');
           $fullname = ucfirst($surname) .' '. ucfirst($firstname);

           $sendEmail1 = $this->sendEmailToReferee($fullname, $email, $id);
           $sendEmail2 = $this->sendEmailToReferee($fullname, $email2, $id);
           $sendEmail3 = $this->sendEmailToReferee($fullname, $email3, $id);

       	   //send email to the applicant to follow up
       	   $applicantEmail = $this->selectColumn('email');
       	   
       	   $this->sendEmailToApplicant($applicantEmail);
			
		   header('location: statement.php');
		}
		public function totalAmount(){
			global $db; 
			$sql = $db->query("SELECT SUM(amount) AS total FROM payment");
			$result = $sql->fetch_assoc();
			return abs($result['total']);
		}
		public function countApplicant(){
			global $db; 
			$all = $db->query("SELECT * FROM user");
			$result = $all->num_rows;
			return $result;
		}
		public function countCompleted()
		{
			global $db; 
			$complete = $db->query("SELECT * FROM user WHERE status = 1");
			$result = $complete->num_rows;
			return $result;
		}
		public function countPgd(){
			global $db; 
			$pgd = $db->query("SELECT  COUNT(type) AS pgds FROM study WHERE type='pgd'");
            $result = $pgd->fetch_assoc();
			return $result['pgds'];
		}
		public function countMasters(){
			global $db; 
			$master = $db->query("SELECT  COUNT(type) AS masters FROM study WHERE type='m.sc'");
            $result = $master->fetch_assoc();
			return $result['masters'];
		}
		public function countPhd(){
			global $db; 
			$phd = $db->query("SELECT  COUNT(type) AS phds FROM study WHERE type='ph.d'");
            $result = $phd->fetch_assoc();
			return $result['phds'];
		}
		public function countMphil(){
			global $db; 
			$mphil = $db->query("SELECT  COUNT(type) AS mphils FROM study WHERE type='m.phil'");
            $result = $mphil->fetch_assoc();
			return $result['mphils'];
		}
		public function AddPayment()
		{
			global $db, $report, $count;
			$desc = $this->sanitize($_POST['desc']);
			$amt = $this->sanitize($_POST['amount']);
             
			if(!is_numeric($amt)){
				$report = 'Please enter a numeric value';
				$count = 1;
			}
			$check = $db->query("SELECT * FROM progpayment WHERE description = '$desc' ");
			if($check->num_rows == 1){
				$report = "This payment description has already been added!";
				$count = 1;
			}else{
				$id=$this->Uid();
				//insert into the progpayment table 
				$progtb = $db->query("INSERT INTO progpayment (id, description, amount) VALUES('$id', '$desc', '$amt')");
				$report = 'Payment Information Successfully Added';
				return; 
			}
			
		}

		public function MakePayment()
		{
			global $db, $report, $count;
			// Start session if not already started
			if (session_status() == PHP_SESSION_NONE) {
				session_start();
			}
		
			// Sanitize input values
			$id = $this->sanitize($_POST['id']);
			$trans_id = $this->sanitize($_POST['trans_id']);
			$amount = $this->sanitize($_POST['amount']);
			$email = $this->sanitize($_POST['email']);
			$ctime = date('Y-m-d H:i:s');
		
			
			// Update the payment table
			$paymentUpdate = $db->query("INSERT INTO payment( id, amount, email, trans_id, success, description, status_reason, message, ctime) 
												VALUES('$id', '$amount', '$email', '$trans_id', 0, 'Application Form', 'Payment Successful', 'Payment Successful', '$ctime')"); 
		
			if ($paymentUpdate) {
					// Update the user table
				$userUpdate = $db->query("UPDATE user SET ispaid = 1 WHERE id = '$id'");
		
				if ($userUpdate) {
					$_SESSION['report'] = 'Payment Information Successfully Updated';
           			$_SESSION['report_type'] = 'success';
				} else {
					$_SESSION['report'] = 'Payment Information Updated but failed to update user';
           			$_SESSION['report_type'] = 'error';
				}
			} else {
					$_SESSION['report'] = 'Failed to update Payment Information';
           			$_SESSION['report_type'] = 'error';
			}
    			header("Location: allapplicant.php");
    			exit;
			
		}
		

		public function AddProgramme()
		{
			global $db, $report, $count; 
			$type = strtolower($this->sanitize($_POST['progtype']));
			$prog = $this->sanitize($_POST['prog']);  
             
			$check = $db->query("SELECT * FROM programmelist WHERE programme = '$prog' AND type= '$type'");

			
			if($check->num_rows == 1){
				$report = "This programme name has already been added!";
				$count = 1;
			}else{
				//insert into the programmelist table 
				$proglist = $db->query("INSERT INTO programmelist (type, programme) VALUES('$type', '$prog')");
				$report = 'Programme Successfully Added To List';
				return ;
			}
			
		}


		public function DeleteNysc()
		{
			global $db, $report; 
			$sn = $_POST['DeleteNysc'];
			$db->query("DELETE FROM nysc WHERE sn ='$sn'");
			$report = "NYSC Certificate Deleted Succesfully";
			return; 
		}
		public function DeleteEdu()
		{
			global $db, $report; 
			$sn = $_POST['DeleteEdu'];
			$db->query("DELETE FROM education WHERE sn ='$sn'");
			$report = "Educational History Deleted Succesfully";
			return; 
		}
		public function DeleteWork()
		{
			global $db, $report; 
			$sn = $_POST['DeleteWork'];
			$db->query("DELETE FROM work WHERE sn ='$sn'");
			$report = "Work Experience Deleted Succesfully";
			return; 
		}
		public function DeletePay()
		{
            global $db, $report;
			$sn = $_POST['DeletePay'];
			$db->query("DELETE FROM progpayment WHERE sn ='$sn'");
			$report = "Payment Category Deleted Succesfully";
			return; 
		}
		public function DeleteProg()
		{
            global $db, $report; 
			$sn = $_POST['DeleteProg'];
			$db->query("DELETE FROM programmelist WHERE sn ='$sn'");
			$report = "Programme Deleted Succesfully";
			return; 
		}

        public function RegisterUser()
        {
			
        	global $db, $report, $count;
        	//collect the data from the form..
			$surname = strtolower($this->sanitize($_POST['surname']));
			$firstname = strtolower($this->sanitize($_POST['firstname']));
			$phone = strtolower($this->sanitize($_POST['phone']));
			$email = strtolower($this->sanitize($_POST['email']));
			$password  = $this->valPass($_POST['pwd']);
			$password2 = $_POST['cpassword'];
            // $this->verifyMail($email); exit;
			$time = time();

			$_SESSION['email'] = $email;
			$_SESSION['surname'] = $surname;
			$_SESSION['firstname'] = $firstname;
			$_SESSION['phone'] = $phone;
			
			if ($password != $password2) {
				$report .= "Password Mismatch";
				$count = 1;
			}
			$checkuser = $db->query("SELECT * FROM user WHERE email='$email'");
			$row = mysqli_fetch_assoc($checkuser);
			if($row >= 1){
				$report .="<br>Email Already Exists";
				$count = 1;
			}
			elseif (empty($count)) { 
			   $id = $this->win_hashs(10);
			   //insert the userid to related tables for relationship and data access 
				
			   $contact = $db->query("INSERT INTO contact(id) VALUES('$id')") or die('Cannot Connect to server1' . $id . $db->error); 
			   $study = $db->query("INSERT INTO study(id) VALUES('$id')") or die('Cannot Connect to server2' . $id . $db->error); 
			   $relation = $db->query("INSERT INTO relation(id) VALUES('$id')") or die('Cannot Connect to server3'. $id. $db->error); 
			   //$education = $db->query("INSERT INTO education(id) VALUES('$id')") or die('Cannot Connect to server4'. $id. $db->error); 
			   //$work = $db->query("INSERT INTO work(id) VALUES('$id')") or die('Cannot Connect to server5'. $id. $db->error);
			   $refs = $db->query("INSERT INTO referees(id) VALUES('$id')") or die('Cannot Connect to server6'. $id. $db->error);

			   $pwd = password_hash($password, PASSWORD_BCRYPT);
			   $sql = $db->query("INSERT INTO user(id, email, password, surname, firstname, phone, created)
				   VALUES('$id', '$email', '$pwd', '$surname', '$firstname', '$phone', '$time')") or die('Cannot Connect to Server4'. $id. $db->error);
				   if($sql){
						$sendmail = $this->verifyMail($email); //sent a link to the user to verify their mail
						$report = 'An Email has been sent to you, Please check your email for verification';
						$_SESSION['report1'] = 'Congratulations Registration Successful! Proceed with your login details ';
						//header("location: login.php"); exit;
					}   	     
			}
		    return;
        }
		//Note this function is not used ...Plesk Panel doesn't support this function..swiftMail library is used instead
		public function emailer($email)
		{
		    
			$EMAIL_FROM_NAME = "ELIZADE UNIVERSITY" ;
			$EMAIL_FROM_ADDR = "admin@pgschool.elizadeuniversity.edu.ng";
			$UNIVERSITY_NAME = "ELIZADE UNIVERSITY";
			$headers = 'From: '.$EMAIL_FROM_NAME.' <'.$EMAIL_FROM_ADDR.'>' . "\r\n";
			$headers .= 'Reply-To: '.$EMAIL_FROM_ADDR . "\r\n";
			$headers .= "MIME-Version: 1.0\r\n";
			$headers .= "Content-Type: text/html; charset=UTF-8\r\n";

			//print_r($headers); exit;

			$subject = 'WELCOME '.$UNIVERSITY_NAME;
			$mailmessage = 'Hi '.$email. ' to our postgradurate application portal';
			$send = mail($email, $subject, $mailmessage, $headers);
			return;
		}
        public function LoginUser()
		{
			global $db, $report, $count;
			$email = strtolower($this->sanitize($_POST['email']));
			$password  = $this->valPass($_POST['pwd']);

			$sql = $db->query("SELECT * FROM user WHERE email='$email'");

			if (mysqli_num_rows($sql) == 1) {
				$row = mysqli_fetch_array($sql);
				if (password_verify($password, $row['password'])) {
					$_SESSION['user_id'] = $row['id'];
					$_SESSION['email'] = $row['email'];
					$_SESSION['transid'] = $this->win_hash(15); //This can be unset in  logout.. but the the value changes.
					$_SESSION['report'] = "Welcome to your dashboard";

					$id = $this->Uid();
					$transid = $_SESSION['transid'];
					//check if user has paid ...  if user has not paid keep inserting in the payment table..
					//we inserted for security purpose...
					//$ispaid = $row['ispaid'];
					//if($ispaid != 1){
					//	$db->query("INSERT INTO payment(id,email,trans_id) VALUES('$id', '$email','$transid')");
					//}
					//populating the referees table with the userid if not existing before ...due to later addition of the referee section
					$checkid = $db->query("SELECT * FROM referees WHERE id = '$id'");
					if(($checkid->num_rows < 1)||($checkid->num_rows == '')){
                         $db->query("INSERT INTO referees (id) VALUES ('$id')");
					}
					
					$checkid = $db->query("SELECT * FROM contact WHERE id = '$id'");
					if(($checkid->num_rows < 1)||($checkid->num_rows == '')){
						$contact = $db->query("INSERT INTO contact(id) VALUES('$id')") or die('Cannot Connect to server1' . $id . $db->error);
					}

					$checkid = $db->query("SELECT * FROM study WHERE id = '$id'");
					if(($checkid->num_rows < 1)||($checkid->num_rows == '')){
						$study = $db->query("INSERT INTO study(id) VALUES('$id')") or die('Cannot Connect to server2' . $id . $db->error);
					}

					$checkid = $db->query("SELECT * FROM relation WHERE id = '$id'");
					if(($checkid->num_rows < 1)||($checkid->num_rows == '')){
						$relation = $db->query("INSERT INTO relation(id) VALUES('$id')") or die('Cannot Connect to server3'. $id. $db->error);
					}

					//$checkid = $db->query("SELECT * FROM education WHERE id = '$id'");
					//if(($checkid->num_rows < 1)||($checkid->num_rows == '')){
						//$education = $db->query("INSERT INTO education(id) VALUES('$id')") or die('Cannot Connect to server4'. $id. $db->error);
					//}

					//$checkid = $db->query("SELECT * FROM work WHERE id = '$id'");
					//if(($checkid->num_rows < 1)||($checkid->num_rows == '')){
						//$work = $db->query("INSERT INTO work(id) VALUES('$id')") or die('Cannot Connect to server5'. $id. $db->error);
					//}
					
					//redirect to the proper dashboard...for admin and student.
					$access = ($row['role'] == 1) ? header('location: admin-dashboard.php') :
					header('location: index.php'); 
					return ;
				}else{
					$report = 'Invalid Login details, Try again.';
					$count = 1;
				}
			}else{
				$report = 'Invalid Login details, Try again';
				$count = 1;
			}
			return;
		}
		public function valPhone($field)
		{
			global $db, $report, $count;
			$field = $this->sanitize(trim($field));
			$query =$db->query("SELECT * FROM user");
			$result = $query->fetch_assoc();
			if($result['phone'] == $field){
				$report = 'This phone number is already existing';
				$count = 1;
			}
			elseif($field == '') {
				$report .= "<br>Phone Number field is required! ";
				$count = 1;
				return;
			} elseif(strlen($field) < 11) {
				$report .= "<br>Phone Number entered is invalid! ";
				$count = 1;
				return;
			} else {
				return $field;
			}
		}
		public function valPhone2($field)
		{
			global $db, $report, $count;
			$field = $this->sanitize(trim($field));
			$query =$db->query("SELECT * FROM contact");
			$result = $query->fetch_assoc();
			if($result['mobile'] == $field){
				$report = 'This phone number is already existing';
				$count = 1;
			}
			elseif($field == '') {
				$report .= "<br>Phone Number field is required! ";
				$count = 1;
				return;
			} elseif(strlen($field) < 11) {
				$report .= "<br>Phone Number entered is invalid! ";
				$count = 1;
				return;
			} else {
				return $field;
			}
		}
        public function valPass($field)
		{
			global $report, $count;
			if ($field == '') {
				$report .= "<br>Password field is required! ";
				$count = 1;
				return;
			} elseif (strlen($field) < 4) {
				$report .= "<br>Password cannot be less than 6 characters! ";
				$count = 1;
				return;
			} else {
				return $this->sanitize($field);
			}
		}
		public function valEmpty($field, $fname)
		{
			global $report, $count;
			$field = $this->sanitize(trim($field));
			if ($field == '') {
				$report .= "<br>" . $fname . " field is required! ";
				$count = 1;
				return;
			} elseif (strlen($field) < 3) {
				$report .= "<br>" . $fname . " entered is too short! ";
				$count = 1;
				return;
			} else {
				return $field;
			}
		}

        
        public function win_hashs($length)
        {
			return substr(str_shuffle(str_repeat('123456789abcdefghijklmnopqrstuvwxyz', $length)), 0, $length);
	    }
	    public function check_login()
		{
		   $verify = $this->selectColumn('verified');
		   if(!isset($_SESSION['user_id']) || ($verify == 0)){
			   header('location: login.php'); 
			   exit;
			}
			return;
		}
		public function activateAccount()
		{
			global $db, $report, $count;
			$email = $this->sanitize($_GET['verifyEmail']); 
			//for this encryption to work, i need to initialize the $_SESSION['user_id'] at Register_user
			//$emailequiv = (sha1($this->selectColumn('email')) == $email) ? $this->selectColumn('email') : '' ;
            //print_r($emailequiv); exit;
			$queryemail = $db->query("SELECT * FROM user WHERE email = '$email'");
            if($queryemail->num_rows == 1){
				$updateuser = $db->query("UPDATE user SET verified=1 WHERE email='$email'");
				$_SESSION['verified'] = 'Welcome Back, Your Account is Verified Successfully!! Login here'; 
				header('location: login.php');
			}
			else{
				return FALSE;
			}
		}
		public function sendEmailToApplicant($email)
		{
			//this function will send email to all the referees 
			$transport = (new Swift_SmtpTransport('hgws12.win.hostgator.com', 465, 'ssl'))
			  ->setUsername('admin@pgschool.elizadeuniversity.edu.ng')
			  ->setPassword('ElizadeAdmin_666')
			;
			$body = '<!DOCTYPE html>
					<html lang="en">
					<body>
					<table id="#" style="border: 0; border-collapse: collapse; margin:0 auto; background: : white; 
				border-radius: 8px; margin-bottom: 16px">
				    <tbody>
				        <tr>
				            <td style="width:546px;vertical-align:top;padding-top:15px">
				                <div style="max-width:600px;margin:0 auto">
				                    <div style="background:white;border-radius:8px;margin-bottom:16px">
				                        <h1 style="font-size:30px;padding-right:30px;padding-left:30px">
				                        NOTIFICATION</h1>
				                        <div style="background:#f4f4f4;padding:30px;border-radius:6px;margin-bottom:20px;margin-left:30px;margin-right:30px">
				                           <p style="color: purple">Please Note that the Referee Form has been sent to your Specified Referees! kindly follow up your request.<br/> Thanks. </p>
				                        </div>
				                    </div>
				                </div>
				            </td>
				        </tr>
                    </tbody>
                    </table>
                    </body>
                    </html>';
			
			// Create the Mailer using your created Transport
			$mailer = new Swift_Mailer($transport);
			// Create a message
			$message = (new Swift_Message('ELIZADE POSTGRADUATE NOTIFICATION'))
			->setFrom(['admin@pgschool.elizadeuniversity.edu.ng' => 'ELIZADE'])
			->setTo($email)
			->setBody($body, 'text/html');
			$result = $mailer->send($message); 
	
		}
		public function sendEmailToReferee($fullname, $email, $id)
		{
			global $db;
			//this function will send email to all the referees 
			$transport = (new Swift_SmtpTransport('hgws12.win.hostgator.com', 465, 'ssl'))
			  ->setUsername('admin@pgschool.elizadeuniversity.edu.ng')
			  ->setPassword('ElizadeAdmin_666')
			  ;
				$body = '<!DOCTYPE html>
					<html lang="en">
					<body>
					<table id="#" style="border: 0; border-collapse: collapse; margin:0 auto; background: : white; 
				border-radius: 8px; margin-bottom: 16px">
				    <tbody>
				        <tr>
				            <td style="width:546px;vertical-align:top;padding-top:15px">
				                <div style="max-width:600px;margin:0 auto">
				                    
				                    <div style="background:white;border-radius:8px;margin-bottom:16px">
				                        <h4 style="font-size:30px;padding-right:30px;padding-left:30px">
				                        REFEREE EVALUATION FORM</h4>
				                        <div style="background:#f4f4f4;padding:30px;border-radius:6px;margin-bottom:20px;margin-left:30px;margin-right:30px">
				                            <p style="color: purple">'.$fullname.' has requested that you complete a <b>REFEREE EVALUATION FORM</b> for his/her postgraduate programme at ELIZADE UNIVERSITY.<br/>Thanks. 
				                            </p>
					                        <a href="http://pgschool.elizadeuniversity.edu.ng/refereeform.php?applicantID='.$id.'&refemail='.$email.'">Click this link to fill the Referee Form
					                        </a>
				                        </div>
				                    </div>
				                </div>
				            </td>
				        </tr>
                    </tbody>
                    </table>
                    </body>
                    </html>';
			// Create the Mailer using your created Transport
			$mailer = new Swift_Mailer($transport);

			// Create a message
			$message = (new Swift_Message('ELIZADE POSTGRADUATE REFEREE FORM'))
			->setFrom(['admin@pgschool.elizadeuniversity.edu.ng' => 'ELIZADE'])
			->setTo($email)
			->setBody($body, 'text/html');
			// Send the message
			$result = $mailer->send($message); 
			//echo ($result > 0) ? TRUE : FALSE;
		}
		public function verifyMail($email)
		{
			// Create the Transport
			global $db, $report, $count;

			//can be included in a file...instead of repeating this lines in other coding email functions
			$transport = (new Swift_SmtpTransport('hgws12.win.hostgator.com', 465, 'ssl'))
			  ->setUsername('admin@pgschool.elizadeuniversity.edu.ng')
			  ->setPassword('ElizadeAdmin_666')
			;
			
			$body = '<!DOCTYPE html>
			<html lang="en">
			<body>
				<div class="wrapper">
				<p>Congratulations!! Welcome to <b>ELIZADE UNIVERSITY POSTGRADUATE PORTAL</b><br/>
				<p>Your account has been created successfully, you can login with your credentials 
				after you have verify your email address by clicking the link below:.</p>
				<a href="http://pgschool.elizadeuniversity.edu.ng/login.php?verifyEmail=' . $email . '">Verify Your Email Address!</a>
				</div>
			</body>

			</html>';
			// Create the Mailer using your created Transport
			$mailer = new Swift_Mailer($transport);

			// Create a message
			$message = (new Swift_Message('ELIZADE POSTGRADUATE ACCOUNT VERIFICATION'))
			  ->setFrom(['admin@pgschool.elizadeuniversity.edu.ng' => 'ELIZADE'])
			  ->setTo($email)
			  ->setBody($body, 'text/html')
			  ;
             $result = $mailer->send($message); 

			//echo ($result == true) ? 'Message Sent' : 'Not Sent';
			//echo ($result > 0) ? TRUE : FALSE;
		}
		public function sendToAllApplicant()
		{
			global $db, $report, $count;
			$body = addslashes($this->sanitize(($_POST['message'])));
			$subject = addslashes($this->sanitize(($_POST['title'])));
           // print_r($_POST); exit; //This shows what we are sending ..
	
            //validate the message coming in..
			if(empty($body) || empty($subject)){
				$report = "Compose your message before pressing the submit button";
				$count = 1;
			}else{
                $unPaidApplicants = array();
				$i=1; //we can sepecify the specific users we want to send mails to as i.e. Where col='val';
				$sql=$db->query("SELECT * FROM user WHERE ispaid=0" )or die(mysqli_error());
				  while($row=mysqli_fetch_array($sql)){ 
					  $e=$i++;
					$email = $row['email'];
                    $unPaidApplicants[] = $email;
					$this->sendEmailToAll($email,$body,$subject);
                    
				}
			    $report = 'Message sent successfully to all '.$e.' pending applicants, They are listed below: <br/>'.implode("<br/> ",                    $unPaidApplicants);
               //print_r($unPaidApplicants); exit; //to show all the emails..
			}
			return;
		}
		public function sendEmailToAll($email, $body, $subject)
		{
			//this function just take in parameters that's all..to send mails..
			$transport = (new Swift_SmtpTransport('hgws12.win.hostgator.com', 465, 'ssl'))
			  ->setUsername('admin@pgschool.elizadeuniversity.edu.ng')
			  ->setPassword('ElizadeAdmin_666');
			$mailer = new Swift_Mailer($transport);
			$message = (new Swift_Message($subject))
			->setFrom(['admin@pgschool.elizadeuniversity.edu.ng' => 'ELIZADE'])
			->setTo($email)
			->setBody($body, 'text/html');
			//this send the mail to the applicants
			$result = $mailer->send($message); 
		}
		public function selectColumn($col=''){
			global $db;
			$id = $this->Uid();
			$sql = $db->query("SELECT * FROM user WHERE id='$id'");
			$row = $sql->fetch_assoc();
			$val = (!empty($col)) ? $row[$col] : FALSE;
			return $val;
		}
		public function getProg($id)
		{
			global $db;
			$sql = $db->query("SELECT * FROM study WHERE id='$id'");
			$result = $sql->fetch_assoc();
			return $result['type'];
		}
		public function getStatus($id)
		{
			global $db; 
			$sql = $db->query("SELECT * FROM user WHERE id='$id'");
            $result = $sql->fetch_assoc();
			$status = ($result['status'] == 1) ? TRUE : FALSE; 
			return $status;
		}

		public function payStatus($id)
		{
			global $db; 
			$sql = $db->query("SELECT * FROM user WHERE id='$id'");
            $result = $sql->fetch_assoc();
			$status = ($result['ispaid'] == 1) ? TRUE : FALSE; 
			return $status;
		}
		public function calculateAmount($id){
			global $db;
			$sql = $db->query("SELECT SUM(amount) AS total FROM payment WHERE id='$id'") or die(mysqli_errno());
			$result = $sql->fetch_assoc();
			return abs($result['total']); 
			
		}
		
		public function adminLevel(){
			$adminacess = $this->selectColumn('role'); //returns role number which is 1...
			if($adminacess == 1){return TRUE; }
			else{return FALSE; }
		}
	    public function Uid(){
			$uid = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;
			return $uid;
		}
		public function sanitize($str)
		{
			global $db;
			return mysqli_real_escape_string($db, $str);
		
		}
		public function Alert()
		{
			global $report, $count;
			
			if($count > 0) {

				echo '<div class="alert alert-danger alert-dismissible" style="position:fixed; top:10px; right:10px; z-index:100000">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
					<i class="icon fa fa-ban"></i>   &nbsp;&nbsp;<b>' . $report . ' </b>&nbsp;&nbsp;&nbsp;
				</div>';
			} else {
				echo '<div class="alert alert-success alert-dismissible" style="position:fixed; top:10px; right:10px; z-index:100000">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
					<i class="icon fa fa-check"></i>  &nbsp;&nbsp;<b>' . $report . '</b>&nbsp;&nbsp;&nbsp;&nbsp;
				</div>';
			}
		    return;
		}

    } 

//creating an object of the class Profile..
$pro = new Profile();
?>
