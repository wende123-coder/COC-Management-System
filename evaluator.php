<?php
session_start();
if($_SESSION['role'] != 'exam_evaluator'){
    header('Location: login.php');
    exit;
}

include 'evaluator_header.php';
?>

<div id="content-wrapper" class="d-flex flex-column">
  <div id="content">
    <div class="container-fluid">
      <h1 class="h3 mb-4 text-gray-800">Exam Evaluator Dashboard</h1>
    </div>
  </div>
</div>

<?php include 'evaluator_footer.php'; ?>
