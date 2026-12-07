<?php



session_start();

$role = $_SESSION['role'];
if ($role == 'exam_evaluator') {
include 'evaluator_header.php';


  


$servername = "localhost";
$username = "root";
$password = "";
$dbname = "coc";

$idd = mysql_real_escape_string($_GET['id']);

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "DELETE FROM schedule WHERE id = '$idd'";


$query1 = mysqli_query($conn, $sql);

                if ($query1) {
                     echo "<script>alert('Deleted Sucssesfuly!!!');window.location='schedules.php';</script>";
                    
                        } else {
                echo "Error on Deleting Question: " . mysqli_error($conn);
                }


mysqli_close($conn);
    
  }else{
    echo "<script>alert('You are Not Allowed To See this Page!');window.location='logout.php';</script>";
  }
?>