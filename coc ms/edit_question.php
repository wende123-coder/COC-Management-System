<?php 
session_start();
include 'provider_header.php';


?>


<?php




$servername = "localhost";
$username = "root";
$password = "";
$dbname = "coc";

$user_id = $_SESSION['user_id'];

$iddd = mysql_real_escape_string($_GET['id']);

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "SELECT * FROM questions WHERE id = '$iddd' AND user_id = '$user_id' LIMIT 1";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    // output data of each row
    while($row = mysqli_fetch_assoc($result)) {
        $selected_id = $row['id'];
        $question_id_db = $row['question_type'];
      





    }
} else {
    echo "0 results";
}




?>

<?php




if($question_id_db == 2){
 
          echo "<script>alert('redirecting to Fill the Blank..');window.location='edit_question_fill_the_blank.php?id=$selected_id';</script>";
          
        }else if ($question_id_db == 3) {
          echo "<script>alert('redirecting to True false..');window.location='edit_question_true_or_false.php?id=$selected_id';</script>";
        
          
        }elseif ($question_id_db == 1) {
          echo "<script>alert('redirecting to Choice..');window.location='edit_question_choice.php?id=$selected_id';</script>";

        }else{
          echo "<script>alert('Unknown Question Type..');window.location='inactive_questions_by_provider.php';</script>";
     
        }

?>