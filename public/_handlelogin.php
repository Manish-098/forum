<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  require "_dbconnect.php";
  $loginemail = $_POST['loginemail'];
  $loginpass = $_POST["loginpass"];

  $sql = "SELECT * FROM `users` WHERE `user_email`='$loginemail'";
  $relogin = $conn->query($sql);
  $num = $relogin->num_rows;
  echo $num;
  if ($num > 0) {
    $row = $relogin->fetch_assoc();
    $pass1 = $row["password"];
    if (password_verify($loginpass, $pass1)) {
      $_SESSION['loggedin'] = true;
      $_SESSION['useremail'] = $loginemail;
      header("Location: /W3school/Project/index.php");
    } else {
      header("Location: /W3school/Project/index.php");
    }
  } else {
    header("Location: /W3school/Project/index.php");
  }
}
