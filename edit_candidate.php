<?php


session_start();

$role = $_SESSION['role'];
if ($role == 'candidate') {
include 'candidate_header.php';

    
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

$sql = "SELECT * FROM candidate WHERE id = '$iddd' LIMIT 1";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    // output data of each row
    while($row = mysqli_fetch_assoc($result)) {
        $selected_id = $row['id'];

        $first_name = $row['first_name'];
        $last_name = $row['last_name'];
        $user_name = $row['user_name'];
        $password = $row['password'];
        $gender = $row['gender'];
        $age = $row['age'];
        $address = $row['address'];
        $email = $row['email'];
        $phone_number = $row['phone_number'];
      




    }
} else {
    echo "No Schedule Selected";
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
                <?php if(isset($_SESSION['pay_error'])){
                    echo '<h1 class="h4 text-red-900 mb-4">'.$_SESSION['pay_error'].'</h1>';

                }else{
                echo '<h1 class="h4 text-gray-900 mb-4">Enroll in New Examination</h1>';

                }
                ?>
              </div>
              <form class="user" action="#" method="POST" enctype="multipart/form-data">
               
                


                <div class="form-group row">
 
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



                <input type="submit" name="submit" class="btn btn-primary btn-user btn-block" value="Update!">
                  
                </a>
               
              </form>
              <hr>
 
         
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



$level = mysql_real_escape_string($_POST['level']);
$sector = mysql_real_escape_string($_POST['sector']);
$occupation = mysql_real_escape_string($_POST['occupation']);
$program = mysql_real_escape_string($_POST['program']);

}

}
?>

