<?php


session_start();

$role = $_SESSION['role'];
if ($role == 'admin') {
include 'admin_header.php';

    
  }else{
    echo "<script>alert('You are Not Allowed To See this Page!');window.location='logout.php';</script>";
  }
  


?>















<?php include 'admin_footer.php';?>