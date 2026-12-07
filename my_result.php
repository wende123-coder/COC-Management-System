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
$id = $_SESSION['user_id'];
$level = $_SESSION['level'];
$occupation = $_SESSION['occupation'];
$sector = $_SESSION['sector'];


$sql = "SELECT * FROM result WHERE candidate_id = '$id'";


$query = $conn->query($sql);

if ($query->num_rows > 0) {
    // output data of each row
    while($row = $query->fetch_assoc()) {

        if($row['status'] == 1){

                if($row['result'] <= 49){
                    echo "<hr/>";
                    echo "<h1 style='text-align: center;color: red;'>Oppps...</h1>";

                    echo "<hr/>";
                    echo "<h1 style='text-align: center;color: red;'>Non Competent!</h1>";
                    echo "<hr/>";
                    echo "<hr/>";

                }else{
                    echo "<br/>";
                    echo "<br/>";
                    
                    echo "<br/>";
                    echo "<hr/>";
                    echo "<hr/>";
                    echo "<h1 style='text-align: center;color: green;'>Congratulation!</h1>";

                    echo "<hr/>";

                    echo "<h1 style='text-align: center;color: green;'>Competent!</h1>";
                    echo "<hr/>";
                    echo "<hr/>";

                }
        }else{
                    echo "<br/>";
                    echo "<br/>";
                    echo "<br/>";
                    echo "<hr/>";
                    echo "<hr/>";

                    echo "<h1 style='text-align: center;color: pink;'>Your Exam is Examined...Please wait for Approval!!</h1>";
                    echo "<hr/>";
                    echo "<hr/>";

        }

    	


     

    }
} else {
    echo "<h1 style='color:red'>You Have Taken No Exam!</h1>";
}


$conn->close();







?>




<?php include 'candidate_footer.php';?>