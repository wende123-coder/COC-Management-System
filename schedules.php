<?php


session_start();

$role = $_SESSION['role'];
if ($role == 'exam_evaluator') {
include 'evaluator_header.php';

    
  }else{
    echo "<script>alert('You are Not Allowed To See this Page!');window.location='logout.php';</script>";
  }
  


?>

  <div class="container-fluid">

          <!-- Page Heading -->
          <h1 class="h3 mb-2 text-gray-800">All Schedules</h1>
          

          <!-- DataTales Example -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">All Schedules</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>Id</th>
                      <th>Description</th>
                      <th>Level</th>
                      <th>Occupation</th>
                      <th>Sector</th>
                      <th>Date</th>
                      <th>Started @</th>
                      <th>Ends @</th>
                      
                      <th>Edit</th>
                      <th>Delete</th>
                    </tr>
                  </thead>
                  <tfoot>
                    <tr>
                      <th>Id</th>
                      <th>Description</th>
                      <th>Level</th>
                      <th>Occupation</th>
                      <th>Sector</th>
                      <th>Date</th>
                      <th>Started @</th>
                      <th>Ends @</th>
                      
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
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM schedule";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // output data of each row
    while($row = $result->fetch_assoc()) {

        echo "<tr>";
        echo "<td>".$row['id']."</td>";
        echo "<td>".$row['description']."</td>";

        
        echo "<td>".$row['level']."</td>";
        echo "<td>".$row['occupation']."</td>";
        echo "<td>".$row['sector']."</td>";

       
        
        echo "<td>".$row['day']."/".$row['month']."/".$row['year']."</td>";
        echo "<td>".$row['start_hour'].":".$row['start_minute']."</td>";
        echo "<td>".$row['end_hour'].":".$row['end_minute']."</td>";
           
        // echo "<td><a href='status.php?id=".$row['id']."'>Change</a></td>";
        echo "<td><a href='edit_schedule.php?id=".$row['id']."'>Edit</a></td>";
        echo "<td><a class='btn btn-danger btn-circle' href='delete_schedule.php?id=".$row['id']."'><i class='fa fa-trash'></i></a></td>";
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


<?php include 'evaluator_footer.php';?>
