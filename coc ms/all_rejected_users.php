<?php


session_start();

$role = $_SESSION['role'];
if ($role == 'admin') {
include 'admin_header.php';

    
  }else{
    echo "<script>alert('You are Not Allowed To See this Page!');window.location='logout.php';</script>";
  }
  


?>








  <div class="container-fluid">

          <!-- Page Heading -->
          <h1 class="h3 mb-2 text-gray-800">All Rejected Users of the system</h1>
          

          <!-- DataTales Example -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">All Rejected of The System</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>Id</th>
                      <th>Full Name</th>
                      <th>User name</th>
                      <th>Gender</th>
                      <th>Address</th>
                      <th>Phone</th>
                      <th>Role</th>
                      <th>Status</th>
                      <th>Edit</th>
                      <th>Delete</th>
                    </tr>
                  </thead>
                  <tfoot>
                    <tr>
                      <th>Id</th>
                      <th>Full Name</th>
                      <th>Username</th>
                      <th>Gender</th>
                      <th>Address</th>
                      <th>Phone</th>
                      <th>Role</th>
                      <th>Status</th>
                      <th>Edit</th>
                      <th>Delete</th>
                    </tr>
                  </tfoot>
                   <tbody>
                  <?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "coc";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} 

$sql = "SELECT * FROM users WHERE status = 0";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // output data of each row
    while($row = $result->fetch_assoc()) {

        echo "<tr>";
        echo "<td>".$row['id']."</td>";


        if($row['status'] == 0){
          echo "<td><p style='color:red'>".$row['first_name']." ".$row['last_name']."</p></td>";
        }else{
          echo "<td><p style='color:green'>".$row['first_name']." ".$row['last_name']."</p></td>";
          
        }
        echo "<td>".$row['user_name']."</td>";

        if($row['gender'] == 1){
          echo "<td>Male</td>";
        }else{
          echo "<td>Female</td>";
        }
        echo "<td>".$row['address']."</td>";
        echo "<td>".$row['phone_number']."</td>";
        echo "<td>".$row['role']."</td>";
          if($row['status'] == 0){
         echo "<td><a href='status_a_u.php?id=".$row['id']."'>activate</a></td>";

        }else{
         echo "<td><a href='status_d_u.php?id=".$row['id']."'>Diactivate</a></td>";

        }
        echo "<td><a href='edit.php?id=".$row['id']."'>Edit</a></td>";
        echo "<td><a class='btn btn-danger btn-circle' href='delete_user.php?id=".$row['id']."'><i class='fa fa-trash'></i></a></td>";
        echo "</tr>";


    }
} else {
    echo "0 results";
}
$conn->close();
?>
                 
                    
                    
                   
                  </tbody>
                </table>
              </div>
            </div>
          </div>

        </div>
        <!-- /.container-fluid -->

      </div>



<?php 
if($_SESSION['role'] == 'admin'){
   include 'admin_footer.php';
 }else if ($_SESSION['role'] == 'manager') {
    include 'manager_footer.php';
 }else{

 }

?>

