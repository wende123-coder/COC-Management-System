<?php


session_start();

$role = $_SESSION['role'];
if ($role == 'admin') {
include 'admin_header.php';

    
  }else{
    echo "<script>alert('You are Not Allowed To See this Page!');window.location='logout.php';</script>";
  }
  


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

$sql = "SELECT * FROM users WHERE id = '$iddd' LIMIT 1";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    // output data of each row
    while($row = mysqli_fetch_assoc($result)) {
        $selected_id = $row['id'];

        $first_name = $row['first_name'];
        $last_name = $row['last_name'];
        $user_name = $row['user_name'];
        $password = $row['password'];
        $gender = $row['gender'];
        $age = $row['age'];
        $address = $row['address'];
        $email = $row['email'];
        $phone_number = $row['phone_number'];
      




    }
} else {
    echo "No Schedule Selected";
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
                <h1 class="h4 text-gray-900 mb-4">Editing <?php echo $first_name ." ".$last_name;?></h1>
              </div>
              <form class="user" action="#" method="POST">
                <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <input type="text" class="form-control form-control-user" id="exampleFirstName" required name="first_name" placeholder="First Name" value="<?php echo $first_name;?>">
                  </div>
                  <div class="col-sm-6">
                    <input type="text" class="form-control form-control-user" id="exampleLastName"required name="last_name" placeholder="Last Name" value="<?php echo $last_name;?>">
                  </div>
                </div>
                
                  

                <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <input type="text" class="form-control form-control-user" id="exampleFirstName" required name="user_name" placeholder="Username" value="<?php echo $user_name;?>">
                  </div>
                  <div class="col-sm-6">
                    <input type="text" class="form-control form-control-user" id="exampleLastName"required name="phone_number" placeholder="Phone Number" value="<?php echo $phone_number;?>">
                  </div>
                </div>
                <div class="form-group">
                  <input type="email" class="form-control form-control-user" id="exampleInputEmail"required name="email" placeholder="Email Address" value="<?php echo $email;?>">
                </div>

                <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <input type="password" class="form-control form-control-user" id="exampleInputPassword" required name="password" placeholder="Password" value="<?php echo $password;?>">
                  </div>
              
                </div>

           

                 <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <input type="number" class="form-control form-control-user" id="exampleFirstName"required name="age" placeholder="age"  value="<?php echo $age;?>">
                  </div>
                 <div class="col-sm-6 mb-3 mb-sm-0">
                      <select required name="gender">

                                <option value="<?php echo $gender;?>"><?php echo $gender;?></option>
                                <option value="1">Male</option>
                                <option value="2">Female</option>
                            </select>
                  </div>
                </div>

                  <div class="form-group">
                  <input type="text" class="form-control form-control-user" id="exampleInputEmail"required name="address" placeholder="Address" value="<?php echo $address;?>">
                </div>
                


                <input type="hidden" name="id" value="<?php echo $selected_id;?>">

             
                



                <input type="submit" name="submit" class="btn btn-primary btn-user btn-block" value="Update">
                  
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

$id = mysql_real_escape_string($_POST['id']);
$first_name = mysql_real_escape_string($_POST['first_name']);
$last_name = mysql_real_escape_string($_POST['last_name']);
$user_name = mysql_real_escape_string($_POST['user_name']);
$phone_number = mysql_real_escape_string($_POST['phone_number']);
$email = mysql_real_escape_string($_POST['email']);
$password = mysql_real_escape_string($_POST['password']);
$confirm_password = mysql_real_escape_string($_POST['confirm_password']);
$address = mysql_real_escape_string($_POST['address']);
$age = mysql_real_escape_string($_POST['age']);
$gender = mysql_real_escape_string($_POST['gender']);
$role = 'admin';

$minute = date('i');
$year = date('Y');
$month = date('m');
$day = date('d');

$account_type = 'admin';






$servername = "localhost";
$username = "root";
$passwordd = "";
$dbname = "coc";

  $conn = new mysqli($servername, $username, $passwordd, $dbname);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
} 

$sql = "UPDATE `coc`.`users` SET `first_name` = '$first_name', `last_name` = '$last_name', `user_name` = '$user_name', `password` = '$password', `gender` = '$gender', `age` = '$age', `address` = '$address', `email` = '$email', `phone_number` = '$phone_number' WHERE `users`.`id` = '$id';";

if ($conn->query($sql) === TRUE) {
     echo "<script>alert('succesfully_Updated!!!');window.location='all_cashiers.php'</script>";

} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();











}


?>

<?php include 'admin_footer.php';?> 
