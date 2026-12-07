<?php 
include 'connection.php';

if(isset($_POST['submit'] )){


$name = mysql_real_escape_string($_POST['name']);
$comment = mysql_real_escape_string($_POST['comment']);
$role = 'manager';

$minute = date('i');
$year = date('Y');
$month = date('m');
$day = date('d');







$sql = "INSERT INTO comment (name,comment,day,month,year) VALUES ('$name','$comment','$day','$month','$year')";




$servername = "localhost";
$username = "root";
$password = "";
$dbname = "coc";

  $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
} 


if ($conn->query($sql) === TRUE) {
     echo "<script>alert('Thanks for Your Comment!!!');window.location='index.php';</script>";

} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();

 









}

?>