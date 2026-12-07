<?php

//start session
session_start();

include 'User.php';

$user = new User();

if(isset($_POST['submit'])){
  $username = mysql_real_escape_string($_POST['user_name']);
  $password = mysql_real_escape_string($_POST['password']);

  $auth = $user->check_login($username,$password);

  if(!$auth){
    $_SESSION['message'] = 'Invalid username or password';
      header('location:login.php');
  }
  else{
    if($auth['status'] == 1){


    $_SESSION['user'] = $auth;
    $_SESSION['name'] = $auth['user_name'];
    $_SESSION['role'] = $auth['role'];
    $_SESSION['user_id'] = $auth['id'];
    $_SESSION['password'] = $auth['password'];
      
    if($auth['role'] === 'admin'){
      header('location:admin.php');
    }
    else if (strtolower($auth['role']) === 'exam_evaluator') {
      header('location:exam_evaluator.php');
      
    }elseif (strtolower($auth['role']) === 'exam_provider') {
      header('location:exam_provider.php');
      
    }elseif (strtolower($auth['role']) === 'candidate') {
      
     

    
      header('location:candidate.php');
      
    }elseif (strtolower($auth['role']) === 'manager') {
      header('location:manager.php');
      
    }else if (strtolower($auth['role']) == 'cashier') {
      header('location:cashier.php');
    }

    else{
      echo "Unknown role contact the administrator!!";
    }
  }else{
    $_SESSION['activate'] = 'Your account is Not Active!';
      header('location:login.php');

  }


  }
}
else{
  $_SESSION['message'] = 'You need to login first';
  header('location:index.php');
}



?>