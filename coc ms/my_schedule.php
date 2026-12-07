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

  $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
} 
$id = $_SESSION['name'];
$level = $_SESSION['level'];
$occupation = $_SESSION['occupation'];
$sector = $_SESSION['sector'];


$sql = "SELECT * FROM Schedule WHERE occupation ='$occupation' AND level = '$level' AND sector = '$sector'";


$query = $conn->query($sql);

if ($query->num_rows > 0) {
    // output data of each row
    while($row = $query->fetch_assoc()) {

    	echo "<h1 style='text-align: center;color: green;'>Your Exam Schedule is :</h1>";
    	echo "<br/>";
    	echo "<hr/>";
    	echo "<h1 style='text-align: center;color: green;'>".$row['description']."</h1>";
    	echo "<hr/>";
    	echo "<h1 style='text-align: center;color: green;'>ON : ".$row['day']."/".$row['month']."/".$row['year']."</h1>";
    	echo "<hr/>";
    	echo "<h1 style='text-align: center;color: green;'>@ ".$row['start_hour']." : ".$row['start_minute']."</h1>";
    	echo "<hr/>";
    	echo "<h1 style='text-align: center;color: green;'>ENDS @ ".$row['end_hour']." : ".$row['end_minute']."</h1>";
    	echo "<hr/>";


     

    }
} else {
    echo "<h1 style='color:red'>You Have No Test Scheduled</h1>";
}


$conn->close();







?>




<?php include 'candidate_footer.php';?>