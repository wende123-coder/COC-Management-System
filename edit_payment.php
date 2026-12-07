<?php


session_start();

$role = $_SESSION['role'];
if ($role == 'cashier') {
    include 'cashier_header.php';


    
  }else{
    echo "<script>alert('You are Not Allowed To See this Page!');window.location='logout.php';</script>";
  }
  


?>
<?php




$servername = "localhost";
$username = "root";
$password = "";
$dbname = "coc";

$user_id = $_SESSION['user_id'];

$iddd = mysql_real_escape_string($_GET['id']);

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "SELECT * FROM rec_number WHERE id = '$iddd' LIMIT 1";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    // output data of each row
    while($row = mysqli_fetch_assoc($result)) {
        $selected_id = $row['id'];

        $first_name = $row['first_name'];
        $last_name = $row['last_name'];
        $rec_number = $row['rec_number'];
      




    }
} else {
    echo "No payment Selected";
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
                <h1 class="h4 text-gray-900 mb-4">Edit Payment for : <?php echo $first_name." ".$last_name;?></h1>
              </div>
              <form class="user" action="#" method="POST">
                <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <input type="text" class="form-control form-control-user" id="exampleFirstName" name="first_name" placeholder="First Name" value="<?php echo $first_name;?>">
                  </div>
                  <div class="col-sm-6">
                    <input type="text" class="form-control form-control-user" id="exampleLastName" name="last_name" placeholder="Last Name" value="<?php echo $last_name;?>">
                  </div>
                </div>
                
       
                  <div class="form-group">
                  <input type="text" class="form-control form-control-user" id="exampleInputEmail" name="rec_number" placeholder="Reciept Number" value="<?php echo $rec_number;?>">
                </div>
                
                <input type="hidden" name="pid" value="<?php echo $selected_id;?>">

                               

             
                



                <input type="submit" name="submit" class="btn btn-primary btn-user btn-block" value="Update">
                  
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

if(isset($_POST['submit'] )){


$first_name = mysql_real_escape_string($_POST['first_name']);
$last_name = mysql_real_escape_string($_POST['last_name']);
$rec_number = mysql_real_escape_string($_POST['rec_number']);
$ppid = mysql_real_escape_string($_POST['pid']);
$status = 0;
$minute = date('i');
$year = date('Y');
$month = date('m');
$day = date('d');

$by = $_SESSION['user_id'];



$user_data = "UPDATE `coc`.`payment` SET `first_name` = '$first_name', `last_name` = '$last_name', `rec_number` = '$rec_number', `byy` = '$by' WHERE `payment`.`id` = '$ppid';";





$servername = "localhost";
$username = "root";
$password = "";
$dbname = "coc";

  $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
} 



if ($conn->query($user_data) === TRUE) {
     echo "<script>alert('Payment Edited Succesfully!!!!');window.location='my_payments_pending.php';</script>";

} else {
    echo "Error: " . $user_data . "<br>" . $conn->error;
}

$conn->close();










}

?>

<?php include 'cashier_footer.php';?>
