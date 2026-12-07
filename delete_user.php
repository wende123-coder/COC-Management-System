<?php




session_start();

$role = $_SESSION['role'];
if ($role == 'admin') {
include 'admin_header.php';

    
  








$id = $_GET['id'];

$server = "localhost";
$username = "root";
$password = "";
$database = "coc";


$connection = new mysqli($server,$username,$password,$database);

if($connection->connect_error){
	die("Error on Connecting" .$connection->connect_error);
}

$sql = "DELETE FROM users where id = '$id'";

if($connection->query($sql)){
	echo "<script>alert('User Deleted Succesfully!');window.location='all_users.php';</script>";
}

else{
	die("Error on Deleting".$sql."<br>".$connection->error);
}






}else{
    echo "<script>alert('You are Not Allowed To See this Page!');window.location='logout.php';</script>";
  }
  








?>