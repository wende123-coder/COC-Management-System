<?php


session_start();

$role = $_SESSION['role'];
if ($role == 'admin') {
include 'admin_header.php';

    
  }else{
    echo "<script>alert('You are Not Allowed To See this Page!');window.location='logout.php';</script>";
  }
  


?>
  <div class="container">

    <div class="card o-hidden border-0 shadow-lg my-5">
      <div class="card-body p-0">
        <!-- Nested Row within Card Body -->
        <div class="row">
          <div class="col-lg-7">
            <div class="p-5">
              <div class="text-center">
                <h1 class="h4 text-gray-900 mb-4">Register a Manager Account!</h1>
              </div>
              <form class="user" action="#" method="POST">
                <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <input type="text" class="form-control form-control-user" id="exampleFirstName"required name="first_name" placeholder="First Name">
                  </div>
                  <div class="col-sm-6">
                    <input type="text" class="form-control form-control-user" id="exampleLastName" required name="last_name" placeholder="Last Name">
                  </div>
                </div>
                
                  

                <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <input type="text" class="form-control form-control-user" id="exampleFirstName" required name="user_name" placeholder="Username">
                  </div>
                  <div class="col-sm-6">
                    <input type="text" class="form-control form-control-user" id="exampleLastName"required name="phone_number" placeholder="Phone Number">
                  </div>
                </div>
                <div class="form-group">
                  <input type="email" class="form-control form-control-user" id="exampleInputEmail" required name="email" placeholder="Email Address">
                </div>

                <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <input type="password" class="form-control form-control-user" id="exampleInputPassword" required name="password" placeholder="Password">
                  </div>
                  <div class="col-sm-6">
                    <input type="password" class="form-control form-control-user" id="exampleRepeatPassword" required name="confirm_password" placeholder="Repeat Password">
                  </div>
                </div>

           

                 <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <input type="number" class="form-control form-control-user" id="exampleFirstName" required name="age" placeholder="age">
                  </div>
                 <div class="col-sm-6 mb-3 mb-sm-0">
                      <select required name="gender">
                                <option>Select Gender</option>
                                <option value="1">Male</option>
                                <option value="2">Female</option>
                            </select>
                  </div>
                </div>

                  <div class="form-group">
                  <input type="text" class="form-control form-control-user" id="exampleInputEmail" required name="address" placeholder="Address">
                </div>
                


                               

             
                



                <input type="submit" name="submit" class="btn btn-primary btn-user btn-block" value="Add Manager">
                  
                </a>
                <hr>
               
              </form>
              <hr>
              <!-- <div class="text-center">
                <a class="small" href="forgot-password.html">Forgot Password?</a>
              </div> -->
              <div class="text-center">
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


$first_name = $conn->real_escape_string($_POST['first_name']);
$last_name = $conn->real_escape_string($_POST['last_name']);
$user_name = $conn->real_escape_string($_POST['user_name']);
$phone_number = $conn->real_escape_string($_POST['phone_number']);
$email = $conn->real_escape_string($_POST['email']);
$password = $conn->real_escape_string($_POST['password']);
$confirm_password = $conn->real_escape_string($_POST['confirm_password']);
$address = $conn->real_escape_string($_POST['address']);
$age = $conn->real_escape_string($_POST['age']);
$gender = $conn->real_escape_string($_POST['gender']);
$role = 'manager';

$minute = date('i');
$year = date('Y');
$month = date('m');
$day = date('d');

$account_type = 'manager';






$user_data = "INSERT INTO users (first_name,last_name,user_name,password,gender,age,address,email,phone_number,role) VALUES ('$first_name','$last_name','$user_name','$password','$gender','$age','$address','$email','$phone_number','$role') ";




if($password === $confirm_password){

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "coc";

  $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
} 

$first_name = $conn->real_escape_string($_POST['first_name']);
$last_name = $conn->real_escape_string($_POST['last_name']);
$user_name = $conn->real_escape_string($_POST['user_name']);
$phone_number = $conn->real_escape_string($_POST['phone_number']);
$email = $conn->real_escape_string($_POST['email']);
$password = $conn->real_escape_string($_POST['password']);
$confirm_password = $conn->real_escape_string($_POST['confirm_password']);
$address = $conn->real_escape_string($_POST['address']);
$age = $conn->real_escape_string($_POST['age']);
$gender = $conn->real_escape_string($_POST['gender']); (first_name,last_name,user_name,password,gender,age,address,email,phone_number,role) VALUES ('$first_name','$last_name','$user_name','$confirm_password','$gender','$age','$address','$email','$phone_number','$role') ";

if ($conn->query($sql) === TRUE) {
     echo "<script>alert('succesfully_registerd!!!');window.location='all_managers.php';</script>";

      header('location:admin.php');
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();

 
}else{
  echo "<script>alert('the passwords doesn't match');</script>";
}








}

?>

<?php include 'admin_footer.php';?>