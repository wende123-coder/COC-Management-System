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
                <h1 class="h4 text-gray-900 mb-4">Change Password</h1>
              </div>
              <form class="user" action="#" method="POST">


                  <div class="form-group">
                  <input type="text" class="form-control form-control-user" id="exampleInputEmail" name="current_password" placeholder="Current Password">
                </div>
                                  <div class="form-group">
                  <input type="text" class="form-control form-control-user" id="exampleInputEmail" name="new_password" placeholder="New Password">
                </div>
                                  <div class="form-group">
                  <input type="text" class="form-control form-control-user" id="exampleInputEmail" name="confirm_new_password" placeholder="Retypen New Password">
                </div>
                


                <input type="hidden" name="iddd" value="<?php echo $_SESSION['user_id'];?>">

             
                



                <input type="submit" name="submit" class="btn btn-primary btn-user btn-block" value="Change">
                  
                </a>
                <hr>
               
              </form>
              <hr>
              <!-- <div class="text-center">
                <a class="small" href="forgot-password.html">Forgot Password?</a>
              </div> -->
              <div class="text-center">
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>

 

<?php 
include 'connection.php';

if(isset($_POST['submit'] )){

$iddd = mysql_real_escape_string($_POST['iddd']);
$current_password = mysql_real_escape_string($_POST['current_password']);
$new_password = mysql_real_escape_string($_POST['new_password']);
$confirm_new_password = mysql_real_escape_string($_POST['confirm_new_password']);

$minute = date('i');
$year = date('Y');
$month = date('m');
$day = date('d');







$servername = "localhost";
$username = "root";
$passwordd = "";
$dbname = "coc";

  $conn = new mysqli($servername, $username, $passwordd, $dbname);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
} 

$sql = "SELECT * FROM users WHERE id = '$iddd' LIMIT 1";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    // output data of each row
    while($row = mysqli_fetch_assoc($result)) {
        $selected_id = $row['id'];

        $user_name = $row['user_name'];
        $old_password = $row['password'];
        $gender = $row['gender'];
        $age = $row['age'];
        $address = $row['address'];
        $email = $row['email'];
        $phone_number = $row['phone_number'];
      




    }

if($new_password === $confirm_new_password){

if($old_password === $current_password){


$sql2 = "UPDATE `coc`.`users` SET `password` = '$new_password' WHERE `users`.`id` = '$selected_id';";

if ($conn->query($sql2) === TRUE) {
     echo "<script>alert('succesfully_Changed!!!');window.location='manager.php'</script>";

} else {
    echo "Error: " . $sql2 . "<br>" . $conn->error;
}

}else{

  echo "Old password Incorrect";
}
}else{
  
  echo "Your New Passwords Doesn't Match";
}

$conn->close();









}

}


?>

<?php include 'admin_footer.php';?> 
