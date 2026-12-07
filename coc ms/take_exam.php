<?php
session_start();
include 'candidate_header.php';


?>

<!-- <style type="text/css">
    * {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}

body {
  background-color: #ffd54f;
}

.container {
  color: #333;
  text-align: center;
}

h1 {
  font-weight: normal;
}

li {
  display: inline-block;
  font-size: 1.0em;
  list-style-type: none;
  padding: 1em;
  text-transform: uppercase;
}

li span {
  display: block;
  font-size: 4.5rem;
}
</style>
<div class="container">
  <h1 id="head">This Exam Ends in:</h1>
  <ul>
    <li><span id="hours"></span>Hours</li>
    <li><span id="minutes"></span>Minutes</li>
    <li><span id="seconds"></span>Seconds</li>
  </ul>
</div>
<hr>
<hr>
<hr>
<hr>
<hr> --></style>
</head>

<body>
<table align="center" cellpadding="0" bgcolor="#FFFFFF" width="800" border="0">
  <tr>
                   
<table width="80%" align="center">
<tr><td>
<tr align="right"><td><form name="cd">
  <span class="labe">Remaining Time</span>:
  <input name="disp" type="text" class="clock" id="txt"  size="10" readonly="true" align="right" border="1" />
  <span class="labe">Minutes</span>
</form></td></tr></td></tr></table></tr></table></body></html>
<hr>
<hr>
<form action="result_calculator.php" method="post">
	

 <?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "coc";
$level = $_SESSION['level'];
$occupation = $_SESSION['occupation'];
$sector = $_SESSION['sector'];
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} 



$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM result WHERE candidate_id = '$user_id'";
$result = $conn->query($sql);

$question_number = 0;
if ($result->num_rows > 0) {
echo "<h1 style='color: green;text-align:center;'>  Dear ".$_SESSION['first_name']." ".$_SESSION['last_name']."</h1>";
echo "<h1 style='color: ;text-align:center;'>You have Taken the COC Examination Already!</h1><hr>";

}else{

$sql2 = "SELECT * FROM Schedule WHERE occupation ='$occupation' AND level = '$level' AND sector = '$sector'";


$query2 = $conn->query($sql2);

if($query2->num_rows <= 0){
  echo "<h1 style='color: green;text-align:center;'>  Dear ".$_SESSION['first_name']." ".$_SESSION['last_name']."</h1>";
  echo "<h1 style='color: ;text-align:center;'>You have No Schedule!</h1><hr>";
}else{
      echo "<h1 style='text-align: center;color: green;'>Your Exam Already Started!!! GooD Luck!</h1>";



$user_id = $_SESSION['user_id'];
$level = $_SESSION['level'];
$occupation = $_SESSION['occupation'];
$sector = $_SESSION['sector'];
$sql = "SELECT * FROM questions WHERE occupation = '$occupation' AND level = '$level' AND sector = '$sector'";
$result = $conn->query($sql);

$question_number = 0;
if ($result->num_rows > 0) {
    // output data of each row
    while($row = $result->fetch_assoc()) {

    	$question_number++;
    	if($row['status'] == 1){

    	if($row['question_type'] == 1){
    		echo "<h5 style='color:green'>#".$question_number.",</h5><span><h1>".$row['question']."</h1></span>";
    		echo "<input required='true' type='radio' name='".$row['id']."' value='1'>".$row['choice1']."<br/>";
    		echo "<input required='true' type='radio' name='".$row['id']."' value='2'>".$row['choice2']."<br/>";
    		echo "<input required='true' type='radio' name='".$row['id']."' value='3'>".$row['choice3']."<br/>";
    		echo "<input required='true' type='radio' name='".$row['id']."' value='4'>".$row['choice4']."<br/>";

    		echo "<hr><br>";
    	}
    	elseif ($row['question_type'] == 2) {
    		echo "<h5 style='color:green'>#".$question_number.",</h5><h1>".$row['question']."</h1>";
    		echo "<input type='text' name='".$row['id']."' placeholder='Make sure your spellings...' required='true' class='form-control form-control-user'/><br/>";
    		
    	}
    	elseif ($row['question_type'] == 3) {
    		echo "<h5 style='color:green'>#".$question_number.",</h5><span><h1>".$row['question']."</h1></span>";
    		echo "<input required='true' type='radio' name='".$row['id']."' >TRUE<br/>";
    		echo "<input required='true' type='radio' name='".$row['id']."' >FALSE<br/>";

    		echo "<hr><br>";
    		
    	}else{

    	}
    	}

        
    }
} 
echo '<input type="submit" name="submit" value="Finished!">';

}


}













$conn->close();
?>




</form>

<!-- 
<script type="text/javascript">const second = 1000,
      minute = second * 60,
      hour = minute * 60,
      day = hour * 24;
<?php

$year = date('Y');
$day = date('d');
$hour = date('h');
$month = date('M');

$date = "'".$month." ".$day.", ".$year." ".$hour.":".date('i').":00'";


//$date = "'Jun 13, 2019 13:00:00'";
//echo "let countDown = new Date(".$date.").getTime(),";
?>
    x = setInterval(function() {

      let now = new Date().getTime(),
          distance = countDown - now;

        document.getElementById('hours').innerText = Math.floor((distance % (day)) / (hour)),
        document.getElementById('minutes').innerText = Math.floor((distance % (hour)) / (minute)),
        document.getElementById('seconds').innerText = Math.floor((distance % (minute)) / second);
      
      //do something later when date is reached
      //if (distance < 0) {
      //  clearInterval(x);
      //  'IT'S MY BIRTHDAY!;
      //}

    }, second)</script>
 -->





<script language="javascript">

var mins
var secs;




function cd() {
  mins = 1 * m("5"); // change minutes here
  secs = 0 + s(":01"); 
  redo();
}

function m(obj) {
  for(var i = 0; i < obj.length; i++) {
      if(obj.substring(i, i + 1) == ":")
      break;
  }
  return(obj.substring(0, i));
}

function s(obj) {
  for(var i = 0; i < obj.length; i++) {
      if(obj.substring(i, i + 1) == ":")
      break;
  }
  return(obj.substring(i + 1, obj.length));
}

function dis(mins,secs) {
  var disp;
  if(mins <= 9) {
      disp = " 0";
  } else {
      disp = " ";
  }
  disp += mins + " .";
  if(secs <= 9) {
      disp += "0" + secs;
  } else {
      disp += secs;
  }
  return(disp);
}

function redo() {
  secs--;
  if(secs == -1) {
      secs = 59;
      mins--;
  }
  document.cd.disp.value = dis(mins,secs); // setup additional displays here.
  if((mins == 0) && (secs == 0)) {
      window.alert(" Hey Time is up. Press OK to close."); 

       window.location = "my_result.php" // redirects to specified page once timer ends and ok button is pressed
  } else {
    cd = setTimeout("redo()",2000);
  }
}

function init() {
  cd();
}
window.onload = init;
</script>
  

<style type="text/css">
<!--
.heading {
  color: #F90;
  font-family: "Comic Sans MS", cursive;
}
.options {
  font-family: "Comic Sans MS", cursive;
  font-size: 16px;
  font-style: oblique;
  color: #F93;
}

.clock {
  font-family: "Lucida Console", Monaco, monospace;
  font-size: 18px;
  color: #FF0000;
}
.labe {
  font-size: 14px;
  font-weight: bold;
  font-family: "Comic Sans MS", cursive;
}


  











<?php include 'candidate_footer.php';?>
