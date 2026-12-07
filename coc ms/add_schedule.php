<?php


session_start();

$role = $_SESSION['role'];
if ($role == 'exam_evaluator') {
include 'evaluator_header.php';

    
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
                <h1 class="h4 text-gray-900 mb-4">Add Exam Schedule Day</h1>
              </div>
              <form class="user" action="#" method="POST">

              	                <div class="form-group row">
                 
                   <input type="text" class="form-control form-control-user" required name="description" placeholder="Descripton">
                   
                </div>
                <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <input type="number" class="form-control form-control-user" id="exampleFirstName"required  name="start_hour" placeholder="Start Hour" required="">
                  </div>
                  <div class="col-sm-6">
                    <input type="number" class="form-control form-control-user" id="exampleLastName" required name="start_minute" placeholder="Start Minute" required="">
                  </div>
                </div>
                 <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <input type="number" class="form-control form-control-user" id="exampleFirstName" required name="end_hour" placeholder="End Hour" required="">
                  </div>
                  <div class="col-sm-6">
                    <input type="number" class="form-control form-control-user" id="exampleLastName" required name="end_minute" placeholder="End Minute" required="">
                  </div>
                </div>
                


                   <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <input type="text" class="form-control form-control-user" id="exampleFirstName"required name="day" placeholder="Day" required="">
                  </div>
                  <div class="col-sm-6">
                    <input type="text" class="form-control form-control-user" id="exampleLastName"required name="month" placeholder="Month" required="">
                  </div>
                </div>
                 <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <input type="text" class="form-control form-control-user" id="exampleFirstName" required name="year" placeholder="Year" required="">
                  </div>
                   <div class="col-sm-6 mb-3 mb-sm-0">
                 </label>Select Level</</label>
                  <select required name="level">
                                <option></option>
                                <option value="1">level1</option>
                                <option value="2">level2</option>
                                    <option value="3">level3</option>
                                   <option value="4">level4</option>
                            </select></div>

                </div>


                


                

                <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                     
                  </div>
                  <div class="col-sm-6">
                  
                  </div>
                </div>


                                <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                  </label>Select Selector</</label>

                     <select required name="sector">
                      <option></option>
                                <option value="it">IT</option>
                                <option value="cisco">cisco</option>
                                    <option value="ict">ICT</option>
                                   <option value="constraction">constraction</option>
                                   <option value="turism">turism</option>
                            </select>
                  </div>
                  <div class="col-sm-6">
                  </label>Select Occupation</</label>
                  
                               <select required name="occupation" required="true">
                                <option></option>
                                <option value="datamining">data mining</option>
                                <option value="os">oprating system</option>
                                    <option value="maintenance">maintenance</option>
                                   <option value="networking">networking</option>
                            </select>
                  </div>
                </div>

                                <div class="form-group row">
          
                             
                             </div>  

             
                



                <input type="submit" name="submit" class="btn btn-primary btn-user btn-block" value="Add Schedule">
                  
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

  
<?php 
include 'connection.php';

if(isset($_POST['submit'] )){


$description = mysql_real_escape_string($_POST['description']);
$start_minute = mysql_real_escape_string($_POST['start_minute']);
$start_hour = mysql_real_escape_string($_POST['start_hour']);
$end_minute = mysql_real_escape_string($_POST['end_minute']);
$end_hour = mysql_real_escape_string($_POST['end_hour']);
$day = mysql_real_escape_string($_POST['day']);
$month = mysql_real_escape_string($_POST['month']);
$year = mysql_real_escape_string($_POST['year']);
$level = mysql_real_escape_string($_POST['level']);
$sector = mysql_real_escape_string($_POST['sector']);
$occupation = mysql_real_escape_string($_POST['occupation']);

$role = 'exam_provider';



$user_id = $_SESSION['user_id'];





$servername = "localhost";
$username = "root";
$password = "";
$dbname = "coc";

  $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
}
/* $currentdate=date('Y');
if ($year>=$currentdate) {

if($start_hour<$end_hour)
{*/
$sql = "INSERT INTO `coc`.`schedule` (`id`, `user_id`, `level`, `occupation`, `sector`, `day`, `month`, `start_minute`, `end_minute`, `start_hour`, `end_hour`, `year`, `description`) VALUES (NULL, '$user_id', '$level', '$occupation', '$sector', '$day', '$month', '$start_minute', '$end_minute', '$start_hour', '$end_hour', '$year','$description')";



if ($conn->query($sql) === TRUE) {
     echo "<script>alert('succesfully  Added!!!');window.location='schedules.php';</script>";

      header('location:schedules.php');
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}
/*}
else{
  echo "<script>alert('start time is greater than end time!!!');</script>";

}
}
else{
  echo "<script>alert('year is less than current date !!!');</script>";

}*/
$conn->close();
}

?>

<?php include 'evaluator_footer.php';?>