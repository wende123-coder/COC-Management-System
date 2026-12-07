<?php


session_start();

$role = $_SESSION['role'];
if ($role == 'exam_evaluator') {
include 'evaluator_header.php';

    
  }else{
    echo "<script>alert('You are Not Allowed To See this Page!');window.location='logout.php';</script>";
  }
  


?>

  <div class="container">

    <div class="card o-hidden border-0 shadow-lg my-5">
      <div class="card-body p-0">
        <!-- Nested Row within Card Body -->
        <div class="row">
          <div class="col-lg-7">
            <div class="p-5">
              <div class="text-center">
                <h1 class="h4 text-gray-900 mb-4">Comment on Reject</h1>
              </div>
              <form class="user" action="#" method="POST">
              			 <div class="form-group">
                  <div class="col-sm-12">

                  <input type="text" name="comment" class="form-control form-control-user" placeholder="Comment" required="">

                  <input type="hidden" name="que_id" value="<?php echo $_GET['id']; ?>">
                <input type="submit" name="submit" class="btn btn-primary btn-user btn-block" value="De-Activate">

              </div></div></form></div></div></div></div></div>
                             
</div>

<?php include 'evaluator_footer.php';?>

<?php

if(isset($_POST['submit'])){


$servername = "localhost";
$username = "root";
$password = "";
$dbname = "coc";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$comment = mysqli_real_escape_string($conn, $_POST['comment']);
$idd  = mysqli_real_escape_string($conn, $_POST['que_id']);

$sql = "SELECT * FROM questions WHERE id = '$idd'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    // output data of each row
    while($row = mysqli_fetch_assoc($result)) {
        $selected_id = $row['id'];
    	$sql = "UPDATE questions SET status=2 WHERE id='$selected_id'";
    	$sql2 = "UPDATE questions SET comment='$comment' WHERE id='$selected_id'";

    	$query1 = mysqli_query($conn, $sql);
    	$query2 = mysqli_query($conn, $sql2);

		    	if ($query1 && $query2) {
    				 echo "<script>alert('De-Activated Sucssesfuly!!!');window.location='rejected_questions.php';</script>";
		    		
						} else {
			    echo "Error Activating record: " . mysqli_error($conn);
				}


    }
} else {
    echo "0 results";
}

mysqli_close($conn);
}
?>