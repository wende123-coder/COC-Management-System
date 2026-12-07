<?php


session_start();

$role = $_SESSION['role'];
if ($role == 'exam_evaluator') {
include 'evaluator_header.php';

    
  }else{
    echo "<script>alert('You are Not Allowed To See this Page!');window.location='logout.php';</script>";
  }
  


?>

<?php include 'evaluator_footer.php'; ?>
