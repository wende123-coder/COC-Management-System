<?php


session_start();

$role = $_SESSION['role'];
if ($role == 'exam_provider') {
include 'provider_header.php';

    
  }else{
    echo "<script>alert('You are Not Allowed To See this Page!');window.location='logout.php';</script>";
  }
  


?>
  <div class="container-fluid">

          <!-- Page Heading -->
          <h1 class="h3 mb-2 text-gray-800">All Choice Questions by <?php echo $_SESSION['name'];?></h1>
          

          <!-- DataTales Example -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary"><?php echo $_SESSION['name'];?>'s Choice Questions</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>Id</th>
                      <th>Question</th>
                      <th>Level</th>
                      <th>Choice 1</th>
                      <th>Choice 2</th>
                      <th>Choice 3</th>
                      <th>Choice 4</th>
                      <th>Answer</th>
                      <th>time</th>
                    </tr>
                  </thead>
                  <tfoot>
                    <tr>
                      <th>Id</th>
                      <th>Question</th>
                      <th>Level</th>
                      <th>Choice 1</th>
                      <th>Choice 2</th>
                      <th>Choice 3</th>
                      <th>Choice 4</th>
                      <th>Answer</th>
                      <th>time</th>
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
$sql = "SELECT * FROM questions WHERE question_type = 1 AND user_id = '$user_id'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // output data of each row
    while($row = $result->fetch_assoc()) {

        echo "<tr>";
        echo "<td>".$row['id']."</td>";

        if($row['status'] == 1){
          echo "<td><p style='color:green'>".$row['question']."</p></td>";
        }else{
          echo "<td><p style='color:red'>".$row['question']."</p></td>";
         
        }
        echo "<td>".$row['level']."</td>";

       
        echo "<td>".$row['choice1']."</td>";
        echo "<td>".$row['choice2']."</td>";
        echo "<td>".$row['choice3']."</td>";
        echo "<td>".$row['choice4']."</td>";
        echo "<td>".$row['answer']."</td>";
        echo "<td>".$row['timee']." min</td>";
        // if($row['status'] == 0){
        //  echo "<td><a href='status.php?id=".$row['id']."'>activate</a></td>";

        // }else{
        //  echo "<td><a href='status.php?id=".$row['id']."'>Diactivate</a></td>";

        // }
        // echo "<td><a href='edit.php?id=".$row['id']."'>Edit</a></td>";
        // echo "<td><a class='btn btn-danger btn-circle' href='delete.php?id=".$row['id']."'><i class='fa fa-trash'></i></a></td>";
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


<?php include 'provider_footer.php';?>
