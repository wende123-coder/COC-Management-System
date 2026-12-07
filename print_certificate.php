
<?php
session_start();
require "vendor/autoload.php";


$servername = "localhost";
$username = "root";
$password = "";
$dbname = "coc";

  $db = new mysqli($servername, $username, $password, $dbname);
    if ($db->connect_error) {
        die("Connection failed: " . $db->connect_error);
} 
?>

<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en">
  <head>
    <title>Coc Certification</title>
<style>
  body{
        background:#008080;
      }
#bg {
  width: 1000px;
  height: 550px;
 
  margin:60px;
  float: left; 
    
}

#id {
  width:700px;
  height:600px;
  position:absolute;
  opacity: 0.88;
font-family: sans-serif;

        transition: 0.4s;
        background-color: #FFFFFF;
        border-radius: 2%;
    }

#id::before {
  content: "";
  position: absolute;
  width: 100%;
  height: 100%;
  background-repeat:repeat-x;
  background-size: 250px 450px;
  opacity: 0.2;
  z-index: -1;
  text-align:center;
 
}
 .container{
        font-size: 12px;
        font-family: sans-serif;
        
      }
     .id-1{
        transition: 0.4s;
        width:250px;
        height:450px;
        background: #FFFFFF;
        text-align:center;
        font-size: 16px;
        font-family: sans-serif;
        float: left;
        margin:auto;        
        margin-left:270px;
        border-radius:2%;

        
      }
</style>
  </head>
<?php 

$sqluse ="SELECT * FROM candidate WHERE id=6 ";
$retrieve = mysqli_query($db,$sqluse);
    $numb=mysqli_num_rows($retrieve); 
  while($foundk = mysqli_fetch_array($retrieve))
                                       {
                                              $profile= $foundk['first_name'];
                        $name = $foundk['last_name'];
                                      }
?>
  <body>
    <script type="text/javascript"> 
    
  window.print();
 </script>
 
      <div id="bg">
            <div id="id">
               <table>
        <tr> <td>
          <?php if($numb!=0 ){
                                    if($profile!=""){echo"<img src='pdf/ministry.jpg'  width='70px' height='70px' alt=''>";}
                  else{
                     echo"<img src='pdf/ministry.jpg' alt='Avatar'  width='70px' height='70px'>";
                      }    
                               }else{
      ?>
          <img src="pdf/ministry.jpg" alt="Avatar"  width="70px" height="70px"> <?php }?>
          </td>
        <td><h3><b>NATIONAL QUALIFICATTION CERTIFICATE</b></h3></td>
       </tr>        
    </table><center>
        <?php  
     $idx = $_GET['id'];
      $sqlmember ="SELECT * FROM candidate WHERE id='$idx' ";
             $retrieve = mysqli_query($db,$sqlmember);
                            $count=0;
                     while($found = mysqli_fetch_array($retrieve))
                   {
                       $title=$found['first_name'];$firstname=$found['first_name'];$sirname=$found['last_name'];$rank=$found['level'];
                       $id=$found['id'];$dept=$found['sector'];$contact=$found['occupation'];
                      $count=$count+1;  $get_time=$found['day']; $time=time(); $pass=$found['level'];
                    $names=$firstname." ".$sirname;
              $profile= $found['image'];
           }     

                
                if($profile!=""){          
                       echo"<img src='$profile' height='175px' width='200px' alt='' style='border: 2px solid black;'>";     
                      }
                else{
                  echo"<img src='admin/images/profile.jpg' height='175px' width='200px' alt='' style='border: 2px solid black;'>";     
                                  
                  } 
                 ?>   </center>              <div class="container" align="center">
      
        <h2 style="margin-top:2%">is awarded to</h2>
        <p style="font-weight: bold;margin-top:1%"><u>___<?php if(isset($names)){ $namez=$names;echo$namez;} ?>___</u></p>
        <h2 style="margin-top:3%">for having demonstrated competence against the Ethiopian Occupational Standard for </h2>
        <h4 style="font-weight: bold;margin-top:1%"><?php if(isset($dept)){ echo '<b>Sector <u>____'. $dept.'____</u>  <b>Level <u>_____'.$pass.'____</u>';} ?></h4>
       <h2 style="margin-top:3%">COMPITENT</h2>
        <p style="margin-top:3%">Issued On:</p>
        <p style="font-weight: bold;margin-top:1%"><?php echo date('d-m-Y'); ?></p> 
         <p style="margin-top:3%">Valid Until:</p>
        <p style="font-weight: bold;margin-top:1%"><?php

            $year = date('Y') + 3;

         echo date('d-m').'-'.$year; ?></p>      
              
      </div>
            </div>
   

        </div>
  </body>
</html>
