<?php
session_start();
if($_SESSION['role'] != 'exam_provider'){
header('Location: login.php');

}

?>


<h1>Exam Provider Page</h1>
