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
$sql = "SELECT * FROM candidate WHERE user_name = '$id'";


$query = $conn->query($sql);

if ($query->num_rows > 0) {
    // output data of each row
    while($row = $query->fetch_assoc()) {

       $_SESSION['cand_id'] = $row['id'];
       $_SESSION['level'] = $row['level'];
      $_SESSION['occupation'] = $row['occupation'];
      $_SESSION['sector'] = $row['sector'];
      $_SESSION['first_name'] = $row['first_name'];
      $_SESSION['last_name'] = $row['last_name'];
      $_SESSION['age'] = $row['age'];
      $_SESSION['password'] = $row['password'];
      $_SESSION['phone_number'] = $row['phone_number'];
      $_SESSION['address'] = $row['address'];
      $_SESSION['day'] = $row['day'];
      $_SESSION['month'] = $row['month'];
      $_SESSION['year'] = $row['year'];
      $_SESSION['email'] = $row['email'];
      $_SESSION['gender'] = $row['gender'];
      $_SESSION['image'] = $row['image'];
      $_SESSION['program'] = $row['program'];

    }
} else {
    echo "0 results";
}


$conn->close();







?>

<?php include 'candidate_footer.php';?>