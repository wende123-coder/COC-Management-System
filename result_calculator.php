
 <?php
 session_start();

 if(isset($_POST['submit'])){

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "coc";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} 
$user_id = $_SESSION['user_id'];
$level = $_SESSION['level'];
$occupation = $_SESSION['occupation'];
$sector = $_SESSION['sector'];
$sql = "SELECT * FROM questions WHERE occupation = '$occupation' AND level = '$level' AND sector = '$sector'";
$result = $conn->query($sql);

$total_question = 0;
$total_marks = 0;



$iddd="";
if ($result->num_rows > 0) {
    // output data of each row
    while($row = $result->fetch_assoc()) {
    	$total_question++;
    	if($row['status'] == 1){

            if($row['question_type'] == 1){
                 if($_POST[$row['id']] == $row['answer']){

                        $total_marks++;
                } 
            }else if($row['question_type'] == 2){
                if($_POST[$row['id']] == strtolower($row['answer'])){
                    $total_marks++;
                }

            }else if($row['question_type'] == 3){

    	      if(strtolower($_POST[$row['id']]) == strtolower($row['answer'])){
                        $total_marks++;
              }


    	       }
            }
            }



$final_result = ($total_marks * 100)/$total_question;



$sql2 = "INSERT INTO result (candidate_id,result,status) VALUES ('$user_id','$final_result',1)";


if($conn->query($sql2))
     echo "<script>alert('You have Taken the Exam Succesfully!!!');window.location='my_result.php';</script>";

    }else{
     echo "<script>alert('There is A problem with the Examination Please Contact the Administrator!!!')k;window.location='my_result.php';</script>";

    }

} else {
    echo "No Exam";
}

$conn->close();
 

?>