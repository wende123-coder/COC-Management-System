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

echo "<h1> Full Name : ".$_SESSION['first_name']." ".$_SESSION['last_name']."</h1>";
echo "<h1> Occupation : ".$_SESSION['occupation']."</h1>";
echo "<h1> Sector : ".$_SESSION['sector']."</h1>";
echo "<h1> Level : ".$_SESSION['level']."</h1>";
echo "<h1> Phone Number : ".$_SESSION['phone_number']."</h1>";
echo "<h1> Address : ".$_SESSION['address']."</h1>";















?>




<?php include 'candidate_footer.php';?>
