<?php



  


$servername = "localhost";
$username = "root";
$password = "";
$dbname = "coc";

$idd = mysql_real_escape_string($_GET['id']);

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "DELETE FROM questions WHERE id = '$idd'";


$query1 = mysqli_query($conn, $sql);

                if ($query1) {
                     echo "<script>alert('Deleted Sucssesfuly!!!');window.location='inactive_questions_by_provider.php';</script>";
                    
                        } else {
                echo "Error on Deleting Question: " . mysqli_error($conn);
                }


mysqli_close($conn);


?>