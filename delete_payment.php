<?php



session_start();

$role = $_SESSION['role'];
if ($role == 'cashier') {


  



$id = $_GET['id'];

$server = "localhost";
$user_name = "root";
$database = "coc";
$password = "";


$conn = new mysqli($server,$user_name,$password,$database);

if($conn->connect_error){
		die("Error on Connecting.." .$conn->connect_error);	
}

$sql = "DELETE FROM rec_number WHERE id = '$id'";

if($conn->query($sql)){
	echo "<script>alert('Payment Deleted Succesfuly!');window.location='my_payments.php';</script>";
}
else{
	die("Error" .$sql."<br />".$conn->error);
}


    
  }else{
    echo "<script>alert('You are Not Allowed To See this Page!');window.location='logout.php';</script>";
  }






?>