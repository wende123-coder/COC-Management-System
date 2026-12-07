<?php 
session_start();
include 'manager_header.php';


?>


  <div class="container">

    <div class="card o-hidden border-0 shadow-lg my-5">
      <div class="card-body p-0">
        <!-- Nested Row within Card Body -->
        <div class="row">
          <div class="col-lg-7">
            <div class="p-5">
              <div class="text-center">
                <h1 class="h4 text-gray-900 mb-4">Changing the role to :</h1>
              </div>
              <form class="user" action="#" method="POST">
                         <div class="form-group">
                  <div class="col-sm-12">

                  <div class="form-group row">
             
                 <div class="form-group">
                    <label>Change Role:</label>
                  <select required name="role">
                                <option value="manager">Manager</option>
                                <option value="exam_evaluator">Exam Evaluator</option>
                                    <option value="exam_provider">Exam Provider</option>
                                <option value="admin">Administrator</option>
                                <option value="candidate">Candidate</option>

                                    
                            </select>
                </div>
                             
                             </div>  

                  <input type="hidden" name="user_id" value="<?php echo $_GET['id']; ?>">
                <input type="submit" name="submit" class="btn btn-primary btn-user btn-block" value="Change Role">

              </div></div></form></div></div></div></div></div>
                             
</div>

<?php include 'evaluator_footer.php';?>

<?php

if(isset($_POST['submit'])){


$servername = "localhost";
$username = "root";
$password = "";
$dbname = "coc";

$role = mysql_real_escape_string($_POST['role']);
$idd  = mysql_real_escape_string($_POST['user_id']);

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "SELECT * FROM users WHERE id = '$idd'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    // output data of each row
    while($row = mysqli_fetch_assoc($result)) {
        $selected_id = $row['id'];
        $selected_role = $row['role'];

     


        $sql = "UPDATE users SET role='$role' WHERE id='$selected_id'";
        
        $query1 = mysqli_query($conn, $sql);

                if ($query1) {
                  session_start();
                      if ($_SESSION['role'] == 'manager') {
                           echo "<script>alert('User Role Changed Sucssesfuly!!!');window.location='change_role_manager.php';</script>";
                    
                              }else{
                     echo "<script>alert('User Role Changed Sucssesfuly!!!');window.location='change_role.php';</script>";

                    
                            }

                   }

                    else {
                  
                echo "Error on Changing Role: " . mysqli_error($conn);
                }
      
          

    }
} else {
    echo "0 results";
}

mysqli_close($conn);
}
?>