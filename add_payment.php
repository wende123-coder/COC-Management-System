<?php

session_start();

$role = $_SESSION['role'];
if ($role == 'cashier') {
    include 'cashier_header.php';
    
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
                <h1 class="h4 text-gray-900 mb-4">Add Payment <?php echo $_SESSION['role'];?></h1>
              </div>
              <form class="user" action="#" method="POST">
                <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <input type="text" class="form-control form-control-user" id="exampleFirstName" required name="first_name" placeholder="First Name">
                  </div>
                  <div class="col-sm-6">
                    <input type="text" class="form-control form-control-user" id="exampleLastName" required name="last_name" placeholder="Last Name">
                  </div>
                </div>
                
       
                  <div class="form-group">
                  <input type="text" class="form-control form-control-user" id="exampleInputEmail" required name="rec_number" placeholder="Reciept Number">
                </div>
                


                <input type="submit" name="submit" class="btn btn-primary btn-user btn-block" value="Add Payment">
                  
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

</html>


<?php 
include 'connection.php';

if(isset($_POST['submit'] )){


$first_name = mysql_real_escape_string($_POST['first_name']);
$last_name = mysql_real_escape_string($_POST['last_name']);
$rec_number = mysql_real_escape_string($_POST['rec_number']);
$status = 0;
$minute = date('i');
$year = date('Y');
$month = date('m');
$day = date('d');

$by = $_SESSION['user_id'];



$user_data = "INSERT INTO `coc`.`rec_number` (`id`, `first_name`, `last_name`, `rec_number`, `byy`, `status`) VALUES (NULL, '$first_name', '$last_name', '$rec_number', '$by', '$status');";





$servername = "localhost";
$username = "root";
$password = "";
$dbname = "coc";

  $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
} 



if ($conn->query($user_data) === TRUE) {
     echo "<script>alert('Payment Added!!!!');window.location='my_payments.php';</script>";

} else {
    echo "Error: " . $user_data . "<br>" . $conn->error;
}

$conn->close();










}

?>

<?php include 'cashier_footer.php';?>