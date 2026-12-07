<?php


session_start();

$role = $_SESSION['role'];
if ($role == 'manager') {
include 'manager_header.php';




  
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "coc";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

//$comment = mysqli_real_escape_string($conn, $_POST['comment']);
$idd  = mysqli_real_escape_string($conn, $_GET['id']);

$sql = "SELECT * FROM users WHERE id = '$idd'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    // output data of each row
    while($row = mysqli_fetch_assoc($result)) {
        $selected_id = $row['id'];
        if($row['role'] !== 'admin'){


    	$sql = "UPDATE users SET status=0 WHERE id='$selected_id'";
    	//$sql2 = "UPDATE questions SET comment='$comment' WHERE id='$selected_id'";

    	$query1 = mysqli_query($conn, $sql);
    	//$query2 = mysqli_query($conn, $sql2);

		    	if ($query1) {
    				 echo "<script>alert('De-Activated Sucssesfuly!!!');window.location='all_approved_users_manager.php';</script>";
		    		
						} else {
			    echo "Error De-Activating record: " . mysqli_error($conn);
				}
}else{
             echo "<script>alert('You cant De-Activate Admin Account!!!');window.location='all_approved_users_manager.php';</script>";

}

    }
} else {
    echo "0 results";
}

mysqli_close($conn);

    
  }else{
    echo "<script>alert('You are Not Allowed To See this Page!');window.location='logout.php';</script>";
  }
?>