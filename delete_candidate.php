<?php



$id = $_GET['id'];

$server = "localhost";
$username = "root";
$password = "";
$database = "coc";


$connection = new mysqli($server,$username,$password,$database);

if($connection->connect_error){
	die("Error on Connecting" .$connection->connect_error);
}


$can_register = 0;

$first_name = mysql_real_escape_string($_GET['first_name']);
$last_name = mysql_real_escape_string($_GET['last_name']);
$user_name = mysql_real_escape_string($_GET['user_name']);


$check_if_payed = "SELECT * FROM users WHERE first_name = '$first_name' AND last_name = '$last_name' AND user_name = '$user_name'";

if ($result = $connection->query($check_if_payed)) {
          
    if($result->num_rows > 0){
      $can_register = 1;
    }


if ($can_register === 1) {
$sql = "DELETE FROM users where id = '$id'";
$sql2 = "DELETE FROM candidate where user_name = '$user_name'";
	

if($connection->query($sql) && $connection->query($sql2)){
	echo "<script>alert('candidate Deleted Succesfully!');window.location='all_candidates.php';</script>";
}

else{
	die("Error on Deleting".$sql."<br>".$connection->error);
}

}
	echo "<script>alert('Deleting Error!');window.location='all_candidates.php';</script>";

}











?>