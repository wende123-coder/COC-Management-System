<?php


session_start();

$role = $_SESSION['role'];
if ($role == 'exam_provider') {
include 'provider_header.php';

    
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
                <h1 class="h4 text-gray-900 mb-4">Add True or False Question</h1>
              </div>
              <form class="user" action="#" method="POST">
                <label>Question</label>
              	                <div class="form-group row">
                 
                    <textarea class="form-control form-control-user" required name="question" rows="5" placeholder="Question Here" required="true">
                    	
                    </textarea> 
                   
                </div>
            
                
                  


                


                

                <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                     <div class="form-group">
                  <input type="number" class="form-control form-control-user" id="exampleInputEmail" required name="time" placeholder="Total Time Allocated in Minutes" required="">
                </div>
                  </div>
                  <div class="col-sm-6">
                  <select required name="level">
                                <option></option>
                                <option value="1">level1</option>
                                <option value="2">level2</option>
                                    <option value="3">level3</option>
                                   <option value="4">level4</option>
                            </select>
                  </div>
                </div>


                                <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                     <select required name="sector">
                                <option></option>
                                <option value="it">IT</option>
                                <option value="cisco">cisco</option>
                                    <option value="ict">ICT</option>
                                   <option value="constraction">constraction</option>
                                   <option value="turism">turism</option>
                            </select>
                  </div>
                  <div class="col-sm-6">
                  
                               <select required name="occupation" required="true">
                                <option>S</option>
                                <option value="datamining">data mining</option>
                                <option value="os">oprating system</option>
                                    <option value="maintenance">maintenance</option>
                                   <option value="networking">networking</option>
                            </select>
                  </div>
                </div>

          
   				 <div class="form-group">
                  <div class="col-sm-12">

                  <select required name="answer" required="true">
                                <option></option>
                                <option value="true">True</option>
                                <option value="false">False</option>
                            </select>
                             
</div>
             
                



                <input type="submit" name="submit" class="btn btn-primary btn-user btn-block" value="Add Question">
                  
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

  
<?php 
include 'connection.php';

if(isset($_POST['submit'] )){


$question = mysql_real_escape_string($_POST['question']);
$choice_1 = 'null';
$choice_2 = 'null';
$choice_3 = 'null';
$choice_4 = 'null';

$time = mysql_real_escape_string($_POST['time']);
$level = mysql_real_escape_string($_POST['level']);
$sector = mysql_real_escape_string($_POST['sector']);
$occupation = mysql_real_escape_string($_POST['occupation']);
$answer = mysql_real_escape_string($_POST['answer']);

$role = 'exam_provider';


$question_type = 3;
$comment = 'null';
$status = 3;

$user_id = $_SESSION['user_id'];





$servername = "localhost";
$username = "root";
$password = "";
$dbname = "coc";

  $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
} 

$sql = "INSERT INTO questions (question_type,question,level,choice1,choice2,choice3,choice4,answer,comment,occupation,sector,status,user_id,timee) VALUES ('$question_type','$question','$level','$choice_1','$choice_2','$choice_3','$choice_4','$answer','$comment','$occupation','$sector','$status','$user_id','$time') ";

if ($conn->query($sql) === TRUE) {
     echo "<script>alert('succesfully_Added!!!');window.location='all_true_or_false_by_provider.php';</script>";

} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();

 









}

?>












<?php include 'provider_footer.php';?>