<?php

if(isset($_POST['submit'])){

  $servername = "localhost";
  $dbuser = "root";
  $dbpass = "";
  $dbname = "coc";

  $conn = new mysqli($servername, $dbuser, $dbpass, $dbname);
  if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
  }

  $name    = $conn->real_escape_string($_POST['name']);
  $comment = $conn->real_escape_string($_POST['comment']);
  $day     = date('d');
  $month   = date('m');
  $year    = date('Y');

  $sql = "INSERT INTO comment (name, comment, day, month, year) VALUES ('$name', '$comment', '$day', '$month', '$year')";

  if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Thanks for Your Comment!');window.location='index.php';</script>";
  } else {
    echo "Error: " . $conn->error;
  }

  $conn->close();
}

?>
