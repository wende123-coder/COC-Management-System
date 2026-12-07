<?php 
session_start();
include 'provider_header.php';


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

$sql = "SELECT * FROM questions WHERE id = '$iddd' AND user_id = '$user_id' LIMIT 1";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    // output data of each row
    while($row = mysqli_fetch_assoc($result)) {
        $selected_id = $row['id'];
        $question_id_db = $row['question_type'];


                  $question = $row['question'];
        $level = $row['level'];
        $choice1 = $row['choice1'];
        $choice2 = $row['choice2'];
        $choice3 = $row['choice3'];
        $choice4 = $row['choice4'];
        $answer = $row['answer'];
        $occupation = $row['occupation'];
        $sector = $row['sector'];
        $time = $row['timee'];
      




    }
} else {
    echo "0 results";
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
                <h1 class="h4 text-gray-900 mb-4">Edit Choice Question</h1>
              </div>
              <form class="user" action="#" method="POST">

                                <div class="form-group row">
                 
                    <textarea class="form-control form-control-user" name="question" rows="5" placeholder="Question Here" required="true" value="<?php echo $question;?>"><?php echo $question;?></textarea> 
                   
                </div>
                <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <input type="text" class="form-control form-control-user" id="exampleFirstName" name="choice_1" placeholder="Choice 1 " required="" value="<?php echo $choice1;?>">
                  </div>
                  <div class="col-sm-6">
                    <input type="text" class="form-control form-control-user" id="exampleLastName" name="choice_2" placeholder="Choice 2" required="" value="<?php echo $choice2;?>">
                  </div>
                </div>
                 <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <input type="text" class="form-control form-control-user" id="exampleFirstName" name="choice_3" placeholder="Choice 3" required="" value="<?php echo $choice3;?>">
                  </div>
                  <div class="col-sm-6">
                    <input type="text" class="form-control form-control-user" id="exampleLastName" name="choice_4" placeholder="Choice 4" required="" value="<?php echo $choice4;?>">
                  </div>
                </div>
                
<input type="hidden" name="question_id" value="<?php echo $iddd;?>">
                  


                


                

                <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                     <div class="form-group">
                  <input type="number" class="form-control form-control-user" id="exampleInputEmail" name="time" placeholder="Total Time Allocated in Minutes" required="" value="<?php echo $time;?>">
                </div>
                  </div>
                  <div class="col-sm-6">
                    <label>Level: </label>
                  <select required name="level">
                                <option value="<?php echo $level;?>"><?php echo $level;?></option>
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
                                <option value="<?php echo $sector;?>"><?php echo $sector;?></option>

                                <option value="it">IT</option>
                                <option value="cisco">cisco</option>
                                    <option value="ict">ICT</option>
                                   <option value="constraction">constraction</option>
                                   <option value="turism">turism</option>
                            </select>
                  </div>
                  <div class="col-sm-6">
                  
                               <select required name="occupation" required="true">
                                <option value="<?php echo $occupation;?>"><?php echo $occupation;?></option>

                                <option value="datamining">data mining</option>
                                <option value="os">oprating system</option>
                                    <option value="maintenance">maintenance</option>
                                   <option value="networking">networking</option>
                            </select>
                  </div>
                </div>

                                <div class="form-group row">
             
           <div class="form-group">
                                <label>What is the Answer</label>

                  <select required name="answer">
                                <option value="<?php echo $answer;?>"><?php echo $answer;?></option>
                                <option value="1">Choice 1</option>
                                <option value="2">Choice 2</option>
                                    <option value="3">Choice 3</option>
                                   <option value="4">Choice 4</option>
                            </select>
                </div>
                             
                             </div>  

             
                



                <input type="submit" name="submit" class="btn btn-primary btn-user btn-block" value="Update Question">
                  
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



  

<?php include 'provider_footer.php';?>


<?php

if(isset($_POST['submit'])){


$servername = "localhost";
$username = "root";
$password = "";
$dbname = "coc";

$question = mysql_real_escape_string($_POST['question']);
$choice_1= mysql_real_escape_string($_POST['choice_1']);
$choice_2 = mysql_real_escape_string($_POST['choice_2']);
$choice_3 = mysql_real_escape_string($_POST['choice_3']);
$choice_4 = mysql_real_escape_string($_POST['choice_4']);

$time = mysql_real_escape_string($_POST['time']);
$level = mysql_real_escape_string($_POST['level']);
$sector = mysql_real_escape_string($_POST['sector']);
$occupation = mysql_real_escape_string($_POST['occupation']);
$answer = mysql_real_escape_string($_POST['answer']);
$question_id = mysql_real_escape_string($_POST['question_id']);

$question_type = 1;


$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}


        

     


        $sql = "UPDATE `coc`.`questions` SET `question` = '$question', `level` = '$level', `choice1` = '$choice_1', `choice2` = '$choice_2', `choice3` = '$choice_3', `choice4` = '$choice_4', `answer` = '$answer', `occupation` = '$occupation', `sector` = '$sector', `status` = '3', `timee` = '$time' WHERE `questions`.`id` = '$question_id'";
        
        $query1 = mysqli_query($conn, $sql);

                if ($query1) {
                     echo "<script>alert('Question Edited Sucssesfuly!!!');window.location='inactive_questions_by_provider.php';</script>";
                    
                        } else {
                echo "Error on Question Update : " . mysqli_error($conn);
                }
      
          



mysqli_close($conn);
}
?> 
