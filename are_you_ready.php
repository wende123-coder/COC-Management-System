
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
$user_id = $_SESSION['user_id'];
$level = $_SESSION['level'];
$occupation = $_SESSION['occupation'];
$sector = $_SESSION['sector'];
$sql = "SELECT * FROM questions WHERE occupation = '$occupation' AND level = '$level' AND sector = '$sector'";
$result = $conn->query($sql);

$total_question = 0;
$total_time = 0;
$a = 0;
if ($result->num_rows > 0) {
    // output data of each row
    while($row = $result->fetch_assoc()) {

    $a++;
    	if($row['status'] == 1){

    		$total_question = $total_question + 1;
    		$total_time = $total_time + $row['timee'];
    	}

        
    }
} else {
    echo "No Exam";
}

$conn->close();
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
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM result WHERE candidate_id = '$user_id'";
$result = $conn->query($sql);

$question_number = 0;
if ($result->num_rows > 0) {
echo "<h1 style='color: green;text-align:center;'>  Dear ".$_SESSION['first_name']." ".$_SESSION['last_name']."</h1>";
echo "<h1 style='color: ;text-align:center;'>You have Taken the COC Examination Already!</h1><hr>";

}
else{

$sql2 = "SELECT * FROM Schedule WHERE occupation ='$occupation' AND level = '$level' AND sector = '$sector'";


$query2 = $conn->query($sql2);

if ($query2->num_rows > 0){
echo "<h1 style='color: green;text-align:center;'>  Dear ".$_SESSION['first_name']." ".$_SESSION['last_name']."</h1>";
echo "<h1 style='color: ;text-align:center;'>You are about to Take the COC Examination</h1><hr>";
echo "<h1 style='text-align:center;color:blue'>You have <mark><u>".$total_question."</u></mark> Questions & <mark><u><b>".$total_time."</b></u></mark> minutes to finish!</h1><br>";
echo "<h1 style='color: green;;text-align:center;'>ARE YOU READY?</h1><hr>";
echo "<hr/>";
echo "<hr/>";
echo "<hr/>";

echo "<a href='take_exam.php' class='btn btn-info'  style='margin-left:300px;' ><b><h1 >I'M READY!</h1></b></a>";
echo "<a href='candidate.php' class='btn btn-danger' style='margin-left:60px;'><b><h1 sty>NO I'M NOT!</h1></b></a>";

echo "<hr/>";
echo "<hr/>";
echo "<hr/>";


}else if($query2->num_rows <= 0){
	echo "<h1 style='color: green;text-align:center;'>  Dear ".$_SESSION['first_name']." ".$_SESSION['last_name']."</h1>";
	echo "<h1 style='color: ;text-align:center;'>You have No Schedule!</h1><hr>";
}else{



	

}
}












?>




<?php include 'candidate_footer.php';?>