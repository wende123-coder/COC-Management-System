<?php


session_start();

$role = $_SESSION['role'];
if ($role == 'manager') {
include 'manager_header.php';

    
  }else{
    echo "<script>alert('You are Not Allowed To See this Page!');window.location='logout.php';</script>";
  }
  


?>



  <div class="container-fluid">

          <!-- Page Heading -->
          

          <!-- DataTales Example -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>Full Name</th>
                      <th>Result</th>
                      <th>Status</th>
                      <th>Print</th>
                    </tr>
                  </thead>
                  <tfoot>
                    <tr>
                      <th>Full Name</th>
                      <th>Result</th>
                      <th>Status</th>
                      <th>Print</th>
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

$sql = "SELECT * FROM result INNER JOIN candidate ON result.candidate_id = candidate.id";
$result = $conn->query($sql);

$total = 0;
if ($result->num_rows > 0) {
    // output data of each row
    while($row = $result->fetch_assoc()) {

        echo "<tr>";
       
        echo "<td>".$row['first_name']." ".$row['last_name']."</td>";
        echo "<td>".$row['result']."</td>";

        if($row['result'] < 50){
        	echo "<td style='color:red'>INCOMPITENT</td>";
        }else{ $total++;
        	echo "<td style='color:green'>COMPITENT</td>";
        }
            if($row['result'] < 50){
        echo "<td>Not Available</td>";
        }else{
        echo "<td><a href='print_certificate.php?id=".$row['candidate_id']."'>Print</a></td>";
        }


        echo "</tr>";



    }
} else {
    echo "0 results";

}
              echo '<h6 class="m-0 font-weight-bold text-primary">'.$total.' CANDIDATES <mark>PASS</mark> THEIR EXAMS..!!</h6>';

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

