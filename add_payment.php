<?php

session_start();

$role = $_SESSION['role'];
if ($role == 'cashier') {
  include 'cashier_header.php';
} else {
  echo "<script>alert('You are Not Allowed To See this Page!');window.location='logout.php';</script>";
}

?>
<div class="container">
  <div class="card o-hidden border-0 shadow-lg my-5">
    <div class="card-body p-0">
      <div class="row">
        <div class="col-lg-7">
          <div class="p-5">
            <div class="text-center">
              <h1 class="h4 text-gray-900 mb-4">Add Payment - <?php echo $_SESSION['role']; ?></h1>
            </div>
            <form class="user" action="#" method="POST">
              <div class="form-group row">
                <div class="col-sm-6 mb-3 mb-sm-0">
                  <input type="text" class="form-control form-control-user" required name="first_name" placeholder="First Name">
                </div>
                <div class="col-sm-6">
                  <input type="text" class="form-control form-control-user" required name="last_name" placeholder="Last Name">
                </div>
              </div>
              <div class="form-group">
                <input type="text" class="form-control form-control-user" required name="rec_number" placeholder="Receipt Number">
              </div>
              <input type="submit" name="submit" class="btn btn-primary btn-user btn-block" value="Add Payment">
              <hr>
            </form>
            <hr>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php
if(isset($_POST['submit'])){

  $servername = "localhost";
  $dbuser = "root";
  $dbpass = "";
  $dbname = "coc";

  $conn = new mysqli($servername, $dbuser, $dbpass, $dbname);
  if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
  }

  $first_name = $conn->real_escape_string($_POST['first_name']);
  $last_name  = $conn->real_escape_string($_POST['last_name']);
  $rec_number = $conn->real_escape_string($_POST['rec_number']);
  $status     = 0;
  $by         = $_SESSION['user_id'];

  $sql = "INSERT INTO `rec_number` (`first_name`, `last_name`, `rec_number`, `byy`, `status`) VALUES ('$first_name', '$last_name', '$rec_number', '$by', '$status')";

  if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Payment Added Successfully!');window.location='my_payments.php';</script>";
  } else {
    echo "Error: " . $conn->error;
  }

  $conn->close();
}
?>

<?php include 'cashier_footer.php'; ?>
