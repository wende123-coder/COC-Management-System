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





$can_user_name = $_SESSION['name'];

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql2 = "SELECT * FROM candidate WHERE user_name = '$can_user_name'";
$result2 = $conn->query($sql2);


$cand_id = 0;

if ($result2->num_rows > 0) {

    while($row = $result2->fetch_assoc()) {

        $cand_id = $row['id'];
    }
} else {
    echo "cant find user";
}





$sql = "SELECT * FROM candidate WHERE id = '$cand_id' LIMIT 1";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    // output data of each row
    while($row = mysqli_fetch_assoc($result)) {
        $selected_id = $row['id'];
        $level = $row['level'];
        $occupation = $row['occupation'];
        $sector = $row['sector'];
        $program = $row['program'];

      




    }
} else {
    echo "There is an Error! contact the administrator for details...";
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



$can_user_name = $_SESSION['name'];


$sql2 = "SELECT * FROM candidate WHERE user_name = '$can_user_name'";
$result2 = $conn->query($sql2);


$cand_id = 0;

if ($result2->num_rows > 0) {

    while($row = $result2->fetch_assoc()) {

        $cand_id = $row['id'];
    }
} else {
    echo "cant find user";
}



$can_register = 0;

$first_name = $_SESSION['first_name'];
$last_name = $_SESSION['last_name'];
$rec_number = mysql_real_escape_string($_POST['rec_number']);


$check_if_payed = "SELECT * FROM rec_number WHERE first_name = '$first_name' AND last_name = '$last_name' AND rec_number = '$rec_number' AND status = 0";

if ($result = $conn->query($check_if_payed)) {
          
    if($result->num_rows > 0){
      $can_register = 1;
    }else{
    echo "<script>alert('Invalid Reciept Number');window.location='my_status.php';</script>";

    }



}


if($can_register === 1){



$level = mysql_real_escape_string($_POST['level']);
$sector = mysql_real_escape_string($_POST['sector']);
$occupation = mysql_real_escape_string($_POST['occupation']);

$update = "UPDATE candidate SET level = '$level',sector='$sector',occupation = '$occupation',rec_number = '$rec_number' WHERE id='$cand_id'";
$rec_used = 'UPDATE rec_number SET status = 1 WHERE rec_number = "$rec_number"';


 $_SESSION['sector'] = $sector;
$_SESSION['occupation'] = $occupation;
$_SESSION['level'] = $level;



$update_rec = $conn->query($rec_used);
$udate_can = $conn->query($update);
if($udate_can && $update_rec){

    echo "<script>alert('You have Succesfully Enrolled in New Exam');window.location='my_status.php';</script>";



}

}

}
?>
<?php include 'candidate_footer.php';?>
