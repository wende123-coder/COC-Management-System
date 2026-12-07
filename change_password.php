<?php include 'candidate_header.php';?>



  <div class="container">

    <div class="card o-hidden border-0 shadow-lg my-5">
      <div class="card-body p-0">
        <!-- Nested Row within Card Body -->
        <div class="row">
          <div class="col-lg-7">
            <div class="p-5">
              <div class="text-center">
                <h1 class="h4 text-gray-900 mb-4">Hi <u><?php echo $_SESSION['password'];?></u> Change Your Password Here...!</h1>
              </div>
              <form class="user" action="#" method="POST">

                <div class="form-group">
                  <input type="text" class="form-control form-control-user" id="exampleInputEmail" name="current_password" placeholder="The Password You are using right now!">
                </div>
                




                <div class="form-group row">
      
                    <input type="text" class="form-control form-control-user" id="exampleFirstName" name="new_password" placeholder="Your New Password">
                    </div>
                 <div class="form-group row">
                    <input type="text" class="form-control form-control-user" id="exampleLastName" name="confirm_new_password" placeholder="Re-write Your New Password Here">
                  </div>
   
                
                  

               




                               

             
                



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

  <!-- Bootstrap core JavaScript-->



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


$userid = $_SESSION['name'];
$current_password = mysql_real_escape_string($_POST['current_password']);
$new_password = mysql_real_escape_string($_POST['new_password']);
$confirm_new_password = mysql_real_escape_string($_POST['confirm_new_password']);



$sql1 = "SELECT * FROM users WHERE id = '$user_id' LIMIT 1";
$result = mysqli_query($conn, $sql1);

if (mysqli_num_rows($result) > 0) {
    // output data of each row
    while($row = mysqli_fetch_assoc($result)) {
        $password = $row['password'];



    }
}



if ($new_password !== $confirm_new_password) {
                     echo "<script>alert('Your New Passwords does not match!!!');window.location='change_password.php';</script>";
	
}

else if ($password !== $current_password) {
			                     echo "<script>alert('Your Current Password is Incorrect!!!!!!');window.location='change_password.php';</script>";
					
				
					

}else{




					$sql = "UPDATE `coc`.`users` SET `password` = 1234 WHERE `users`.`id` = '$user_id';";


			        $query2 = mysqli_query($conn, $sql);

			                if ($query2) {
			                	$_SESSION['password'] = $new_password;
			                     echo "<script>alert('Your Password Changed Sucssesfuly!!!');window.location='my_status.php';</script>";
			                    
			                        } else {
			                echo "Error on Changing Password : " . mysqli_error($conn);
			                }



			}


	

	
      
          



mysqli_close($conn);







}



?>




<?php include 'candidate_footer.php';?>


