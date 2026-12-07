

<?php


session_start();

$role = $_SESSION['role'];
if ($role == 'exam_evaluator') {
include 'evaluator_header.php';

    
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

$sql = "SELECT * FROM schedule WHERE id = '$iddd' LIMIT 1";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    // output data of each row
    while($row = mysqli_fetch_assoc($result)) {
        $selected_id = $row['id'];

        $description = $row['description'];
        $level = $row['level'];
        $occupation = $row['occupation'];
        $sector = $row['sector'];
        $day = $row['day'];
        $month = $row['month'];
        $year = $row['year'];
        $start_minute = $row['start_minute'];
        $end_minute = $row['end_minute'];
        $start_hour = $row['start_hour'];
        $end_hour = $row['end_hour'];
      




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
                <h1 class="h4 text-gray-900 mb-4">Edit: <?php echo $description;?></h1>
              </div>
              <form class="user" action="#" method="POST">

              	                <div class="form-group row">
                 
                   <input type="text" class="form-control form-control-user" name="description" placeholder="Descripton" value="<?php echo $description;?>">
                   
                </div>
                <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <input type="text" class="form-control form-control-user" id="exampleFirstName" name="start_hour" placeholder="Start Hour" required="" value="<?php echo $start_hour;?>">
                  </div>
                  <div class="col-sm-6">
                    <input type="text" class="form-control form-control-user" id="exampleLastName" name="start_minute" placeholder="Start Minute" required="" value="<?php echo $start_minute;?>">
                  </div>
                </div>
                 <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <input type="text" class="form-control form-control-user" id="exampleFirstName" name="end_hour" placeholder="End Hour" required="" value="<?php echo $end_hour;?>">
                  </div>
                  <div class="col-sm-6">
                    <input type="text" class="form-control form-control-user" id="exampleLastName" name="end_minute" placeholder="End Minute" required="" value="<?php echo $end_minute;?>">
                  </div>
                </div>
                
                  <input type="hidden" name="schedule_id" value="<?php $iddd;?>">

                   <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <input type="text" class="form-control form-control-user" id="exampleFirstName" name="day" placeholder="Day" required="" value="<?php echo $day;?>">
                  </div>
                  <div class="col-sm-6">
                    <input type="text" class="form-control form-control-user" id="exampleLastName" name="month" placeholder="Month" required="" value="<?php echo $month;?>">
                  </div>
                </div>
                 <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <input type="text" class="form-control form-control-user" id="exampleFirstName" name="year" placeholder="Year" required="" value="<?php echo $year;?>">
                  </div>
                   <div class="col-sm-6 mb-3 mb-sm-0">
                 </label>Select Level</</label>
                  <select required name="level">
                                <option value="<?php echo $level;?>"><?php echo $level;?></option>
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
                      <option value="<?php echo $sector;?>"><?php echo $sector;?></option>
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
                                <option value="<?php echo $occupation;?>"><?php echo $occupation;?></option>
                                <option>Select Occupation</option>
                                <option value="datamining">data mining</option>
                                <option value="os">oprating system</option>
                                    <option value="maintenance">maintenance</option>
                                   <option value="networking">networking</option>
                            </select>
                  </div>
                </div>

                                <div class="form-group row">
             
   				 
                             
                             </div>  

             
                



                <input type="submit" name="submit" class="btn btn-primary btn-user btn-block" value="Edit Schedule">
                  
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

$sql = "UPDATE `coc`.`schedule` SET `user_id` = '$user_id', `description` = '$description', `level` = '$level', `occupation` = '$occupation', `sector` = '$sector', `day` = '$day', `month` = '$month', `start_minute` = '$start_minute', `end_minute` = '$end_minute', `start_hour` = '$start_hour', `end_hour` = '$end_hour', `year` = '$year' WHERE `schedule`.`id` = '$iddd';
";



if ($conn->query($sql) === TRUE) {
     echo "<script>alert('succesfully_Edited!!!');window.location='schedules.php';</script>";

} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();

 










}

?>












<?php include 'evaluator_footer.php';?>