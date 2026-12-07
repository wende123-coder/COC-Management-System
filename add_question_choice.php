<?php


session_start();

$role = $_SESSION['role'];
if ($role == 'exam_provider') {
include 'provider_header.php';

    
  }else{
    echo "<script>alert('You are Not Allowed To See this Page!');window.location='l.php';</script>";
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
                <h1 class="h4 text-gray-900 mb-4">Add Choice Question</h1>
              </div>
              <form class="user" action="#" method="POST">

              	                <div class="form-group row">
                 
                    <textarea class="form-control form-control-user" required name="question" rows="5" placeholder="Question Here" required="true"></textarea> 
                   
                </div>
                <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <input type="text" class="form-control form-control-user" id="exampleFirstName" required name="choice_1" placeholder="Choice 1 " required="">
                  </div>
                  <div class="col-sm-6">
                    <input type="text" class="form-control form-control-user" id="exampleLastName" required name="choice_2" placeholder="Choice 2" required="">
                  </div>
                </div>
                 <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <input type="text" class="form-control form-control-user" id="exampleFirstName" required name="choice_3" placeholder="Choice 3" required="">
                  </div>
                  <div class="col-sm-6">
                    <input type="text" class="form-control form-control-user" id="exampleLastName" required name="choice_4" placeholder="Choice 4" required="">
                  </div>
                </div>
                
                  


                


                

                <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                     <div class="form-group">
                  <input type="number" class="form-control form-control-user" id="exampleInputEmail"required  name="time" placeholder="Total Time Allocated in Minutes" required="">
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
                                <option></option>
                                <option value="datamining">data mining</option>
                                <option value="os">oprating system</option>
                                    <option value="maintenance">maintenance</option>
                                   <option value="networking">networking</option>
                            </select>
                  </div>
                </div>

                                <div class="form-group row">
             
   				 <div class="form-group">
                  <select required name="answer">
                                <option></option>
                                <option value="1">Choice 1</option>
                                <option value="2">Choice 2</option>
                                    <option value="3">Choice 3</option>
                                   <option value="4">Choice 4</option>
                            </select>
                </div>
                             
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

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "coc";

  $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
} 

$question = $conn->real_escape_string($_POST['question']);
$choice_1= $conn->real_escape_string($_POST['choice_1']);
$choice_2 = $conn->real_escape_string($_POST['choice_2']);
$choice_3 = $conn->real_escape_string($_POST['choice_3']);
$choice_4 = $conn->real_escape_string($_POST['choice_4']);

$time = $conn->real_escape_string($_POST['time']);
$level = $conn->real_escape_string($_POST['level']);
$sector = $conn->real_escape_string($_POST['sector']);
$occupation = $conn->real_escape_string($_POST['occupation']);
$answer = $conn->real_escape_string($_POST['answer']);

$role = 'exam_provider';


$question_type = 1;
$comment = 'null';
$status = 3;

$user_id = $_SESSION['user_id'];

$sql = "INSERT INTO questions (question_type,question,level,choice1,choice2,choice3,choice4,answer,comment,occupation,sector,status,user_id,timee) VALUES ('$question_type','$question','$level','$choice_1','$choice_2','$choice_3','$choice_4','$answer','$comment','$occupation','$sector','$status','$user_id','$time') ";

if ($conn->query($sql) === TRUE) {
     echo "<script>alert('succesfully_Added!!!');window.location='all_choices_by_provider.php';</script>";

      header('location:all_choices_by_provider.php');
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();

 










}

?>












<?php include 'provider_footer.php';?>