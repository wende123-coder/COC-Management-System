
<?php
   include 'admin_header.php';



 ?>


  <div class="container-fluid">

          <!-- Page Heading -->
          <h1 class="h3 mb-2 text-gray-800">All Recieved Comments</h1>
          

          <!-- DataTales Example -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">All Recieved Comments</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>Name</th>
                      <th>Comment</th>
                      <th>Recieved@</th>
                      <th>Delete</th>
                    </tr>
                  </thead>
                  <tfoot>
                    <tr>
                      <th>Name</th>
                      <th>Comment</th>
                      <th>Recieved@</th>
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


$sql = "SELECT * FROM `comment`";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // output data of each row
    while($row = $result->fetch_assoc()) {

        echo "<tr>";

        echo "<td>".$row['name']."</td>";
        echo "<td>".$row['comment']."</td>";
        echo "<td>".$row['day']."/".$row['month']."/".$row['year']."</td>";

        
        echo "<td><a class='btn btn-danger btn-circle' href='delete_comment.php?id=".$row['id']."'><i class='fa fa-trash'></i></a></td>";
        echo "</tr>";


    }
} else {
    echo "No Comments Yet!";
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
include 'admin_footer.php';

?>
