<?php


$id = $_GET['id'];

$server = "localhost";
$user_name = "root";
$database = "coc";
$password = "";


$conn = new mysqli($server,$user_name,$password,$database);

if($conn->connect_error){
		die("Error on Connecting.." .$conn->connect_error);	
}

$sql = "DELETE FROM comment WHERE id = '$id'";

if($conn->query($sql)){
	echo "<script>alert('Comment Deleted Succesfuly!');window.location='all_comments.php';</script>";
}
else{
	die("Error" .$sql."<br />".$conn->error);
}








?>