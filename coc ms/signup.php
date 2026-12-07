<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">

  <title>COC - Sign Up</title>

  <!-- Custom fonts for this template-->
  <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

  <!-- Custom styles for this template-->
  <link href="assets/css/sb-admin-2.min.css" rel="stylesheet">

</head>

<body class="bg-gradient-primary">

  <div class="container">

    <div class="card o-hidden border-0 shadow-lg my-5">
      <div class="card-body p-0">
        <!-- Nested Row within Card Body -->
        <div class="row">
          <div class="col-lg-5 d-none d-lg-block bg-register-image"></div>
          <div class="col-lg-7">
            <div class="p-5">
              <div class="text-center">
                <?php session_start(); if(isset($_SESSION['pay_error'])){
                    echo '<h1 class="h4 text-red-900 mb-4">'.$_SESSION['pay_error'].'</h1>';

                }else{
                echo '<h1 class="h4 text-gray-900 mb-4">Register</h1>';

                }
                ?>
              </div>
			  <script language="javascript">
  function check()
  {
	  //assign the fields
	   var id = document.getElementById('id');
var first_name = document.getElementById('first_name');
var last_name=document.getElementById('last_name');
var user_name=document.getElementById('user_name');
var password=document.getElementById('password');
var phone_number = document.getElementById('phone_number');
 // Check your input in the order that it appears in the form!
 
   if(isAlphabet(first_name, "please fill your firstName letters only")){  
	if(lengthRestriction(first_name, 3, 15,"for your first name")){
		if(isAlphabet(last_name, "please fill your lastname letters only")){  
	if(lengthRestriction(last_name, 3, 15,"for your lastname ")){
		if(isAlphabet(user_name, "please fill your username letters only")){  
	if(lengthRestriction(user_name, 3, 15,"for your username ")){
		if(isAlphanumeric(password, "please fill your password letters and characters")){  
	if(lengthRestriction(password, 3, 15,"for your password ")){
		
		if(phoneRestriction(phone_number)){
		if(lengthRestriction(phone_number, 10, 10,"enter valid phonenumber")){
  }}}}}}}}}}}
   
   function isAlphabet(elem, helperMsg){
	var alphaExp = /^[a-zA-Z]+$/;
	if(elem.value.match(alphaExp)){
		return true;
	}else{
		alert(helperMsg);
		elem.focus();
		return false;
	}
}
function phoneValidator(elem, helperMsg){
	var phoneExp = /^\d{3}\d{3}\d{4}$/;
	if(elem.value.match(phoneExp)){
		return true;
	}else{
		alert(helperMsg);
		elem.focus();
		return false;
	}}
function lengthRestriction(elem, min, max, helperMsg){
	var uInput = elem.value;
	if(uInput.length >= min && uInput.length <= max){
		return true;
	}else{
		alert("Please enter between " +min+ " and " +max+ " characters" +helperMsg);
		elem.focus();
		return false;
	}
}


function ageRestriction(elem){
    	if(elem.value<18 ||elem.value>120)
	{
	alert("enter valid age between 18 and 120");
	elem.focus();
	return false;}
	else{
  return true;
	}
}
function notEmpty(elem, helperMsg){
	if(elem.value.length ==0){
		alert(helperMsg);
		elem.focus(); 
		return false;
		}
		return true;
}
function isNumeric(elem, helperMsg){
	var numericExpression = /^[0-9,-,/]+$/;
	if(elem.value.match(numericExpression)){
		return true;
	}
	else{
		alert(helperMsg);
		elem.focus();
		return false;
	}
}
function isAlphanumeric(elem, helperMsg){
	var alphaExp = /^[0-9a-zA-Z /]+$/;
	if(elem.value.match(alphaExp)){
		return true;
	}else{
		alert(helperMsg);
		elem.focus();
		return false;
	}
}

   </script>
              <form class="user" action="#" method="POST" enctype="multipart/form-data">
                <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <input type="text" class="form-control form-control-user" id="exampleFirstName" name="first_name"  required="true" placeholder="First Name">
                  </div>
                  <div class="col-sm-6">
                    <input type="text" class="form-control form-control-user" id="exampleLastName" name="last_name"  required="true" placeholder="Last Name">
                  </div>
                </div>
                


                <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <input type="text" class="form-control form-control-user" id="exampleFirstName" name="user_name"  required="true" placeholder="Username">
                  </div>
                  <div class="col-sm-6">
                    <input type="text" class="form-control form-control-user" id="exampleLastName" name="phone_number"  required="true" placeholder="Phone Number">
                  </div>
                </div>
                <div class="form-group">
                  <input type="email" class="form-control form-control-user" id="exampleInputEmail" name="email"  required="true" placeholder="Email Address">
                </div>

                <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <input type="password" class="form-control form-control-user" id="exampleInputPassword" name="password"  required="true" placeholder="Password">
                  </div>
                  <div class="col-sm-6">
                    <input type="password" class="form-control form-control-user" id="exampleRepeatPassword" name="confirm_password"  required="true" placeholder="Repeat Password">
                  </div>
                </div>

                 <div class="form-group">
                  <input type="text" class="form-control form-control-user" id="exampleInputEmail" name="address"  required="true" placeholder="Address">
                </div>

                 <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <input type="number" class="form-control form-control-user" id="exampleFirstName" name="age"  required="true" placeholder="age">
                  </div>
                  <div class="col-sm-6">
                    <input type="file" class="form-control form-control-" id="exampleLastName" name="file">
                  </div>
                </div>

                <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                      <select required name="gender">
                                <option>Select Gender</option>
                                <option value="1">Male</option>
                                <option value="2">Female</option>
                            </select>
                  </div>
                  <div class="col-sm-6">
                  <select required name="level">
                                <option>Select Level</option>
                                <option value="1">level1</option>
                                <option value="2">level2</option>
                                    <option value="3">level3</option>
                                   <option value="4">level4</option>
                            </select>
                  </div>
                </div>


                                <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                     <select required name="sector">
                                <option>Select Sector</option>
                                <option value="it">IT</option>
                                <option value="cisco">cisco</option>
                                    <option value="ict">ICT</option>
                                   <option value="constraction">constraction</option>
                                   <option value="turism">turism</option>
                            </select>
                  </div>
                  <div class="col-sm-6">
                  
                               <select required name="occupation">
                                <option>Select Course</option>
                                <option value="datamining">data mining</option>
                                <option value="os">oprating system</option>
                                    <option value="maintenance">maintenance</option>
                                   <option value="networking">networking</option>
                            </select>
                  </div>
                </div>

              <div class="form-group row">
                  <div class="col-sm-6">
                               <select required name="program">

                               <option>Select Program</option>
                                <option value="regular">Regular</option>
                                <option value="extention">Extention</option>
                                    <option value="distance">Distance</option>
                            </select>
                  </div>
              </div>

                <div class="form-group">
                  <input type="text" class="form-control form-control-user" id="exampleInputEmail" name="rec_number"  required="true" placeholder="Reciept Number">
                </div>



                <input type="submit" name="submit" class="btn btn-primary btn-user btn-block" value="Sign Up!">
                  
                </a>
               
              </form>
              <hr>
              <!-- <div class="text-center">
                <a class="small" href="forgot-password.html">Forgot Password?</a>
              </div> -->
              <div class="text-center">
                <a class="small" href="login.php">Already have an account? Login!</a>
              </div>
              <div class="text-center">
                <a class="small" href="index.php">Change Idea? Go Back!</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>

  <!-- Bootstrap core JavaScript-->
  <script src="assets/vendor/jquery/jquery.min.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

  <!-- Core plugin JavaScript-->
  <script src="assets/vendor/jquery-easing/jquery.easing.min.js"></script>

  <!-- Custom scripts for all pages-->
  <script src="assets/js/sb-admin-2.min.js"></script>

</body>

</html>


<?php 
include 'connection.php';

if(isset($_POST['submit'] )){


$servername = "localhost";
$username = "root";
$password = "";
$dbname = "coc";

  $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
} 





$can_register = 0;

$first_name = mysql_real_escape_string($_POST['first_name']);
$last_name = mysql_real_escape_string($_POST['last_name']);
$rec_number = mysql_real_escape_string($_POST['rec_number']);


$check_if_payed = "SELECT * FROM rec_number WHERE first_name = '$first_name' AND last_name = '$last_name' AND rec_number = '$rec_number' AND status = 0";

if ($result = $conn->query($check_if_payed)) {
          
    if($result->num_rows > 0){
      $can_register = 1;
    }



}


if($can_register === 1){


$user_name = mysql_real_escape_string($_POST['user_name']);
$phone_number = mysql_real_escape_string($_POST['phone_number']);
$email = mysql_real_escape_string($_POST['email']);
$password = mysql_real_escape_string($_POST['password']);
$confirm_password = mysql_real_escape_string($_POST['confirm_password']);
$address = mysql_real_escape_string($_POST['address']);
$age = mysql_real_escape_string($_POST['age']);
$gender = mysql_real_escape_string($_POST['gender']);
$level = mysql_real_escape_string($_POST['level']);
$sector = mysql_real_escape_string($_POST['sector']);
$occupation = mysql_real_escape_string($_POST['occupation']);
$program = mysql_real_escape_string($_POST['program']);
$role = 'candidate';

$minute = date('i');
$year = date('Y');
$month = date('m');
$day = date('d');

$account_type = 'candidate';

$target_location = "images/";

$target_location = $target_location.$_FILES['file']['name'];
$image = $target_location;
if(move_uploaded_file($_FILES['file']['tmp_name'],$target_location)){
}
else
{
echo "There was an error uploading the file, please try again";
}


$candidate_data = "INSERT INTO candidate (first_name,last_name,age,password,phone_number,address,day,month,year,email,gender,image,rec_number,
  level,occupation,role,sector,program,user_name) VALUES ('$first_name','$last_name','$age','$password','$phone_number','$address','$day','$month',
  '$year','$email','$gender','$image','$rec_number','$level','$occupation','$role','$sector','$program','$user_name') ";


$user_data = "INSERT INTO users (first_name,last_name,user_name,password,gender,age,address,email,phone_number,role) VALUES ('$first_name','$last_name','$user_name','$password','$gender','$age','$address','$email','$phone_number','$role') ";

$delete_payement = "UPDATE rec_number SET status = 1 WHERE first_name = '$first_name'";



if($password === $confirm_password){

if ($conn->query($candidate_data) && $conn->query($user_data) && $conn->query($delete_payement)) {
     echo "<script>alert('succesfully_registerd!!!');window.location='login.php';</script>";

} else {

  $_SESSION['pay_error'] = 'Your Reciept Number Information InCorrect!';
     echo "<script>alert('Your Reciept Number Information InCorrect! Please Pay at the Cashier!!!');window.location='signup.php';</script>";

    echo "Error: " . $candidate_data . "<br>" . $conn->error;
}

$conn->close();



}
else{
  echo "<script>alert('the passwords doesn't match');</script>";
}


} else {

  $_SESSION['pay_error'] = 'Your Reciept Number Information InCorrect!';
     echo "<script>alert('Your Reciept Number Information InCorrect! Please Pay at the Cashier!!!');window.location='signup.php';</script>";

    echo "Error: " . $candidate_data . "<br>" . $conn->error;
}





}

?>

