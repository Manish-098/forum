<?php
$signUP = false;
$showError = false;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  require "_dbconnect.php";
  $email = $_POST['email'];
  $pass = $_POST['password'];
  $cpass = $_POST['cpassword'];

  $exitssql = "SELECT * FROM `users` WHERE `user_email` = '$email'";
  $result = $conn->query($exitssql);
  $nums = $result->num_rows;
  if ($nums > 0) {
    $showError = "Email already in use";
    header("Location:/W3school/Project/index.php?success=false&error=$showError");
    exit;
  } else {
    if ($pass == $cpass) {
      $hash = password_hash($pass, PASSWORD_DEFAULT);
      $sql = "INSERT INTO `users` ( `user_email`, `password`, `signupTime`) VALUES ( '$email', '$hash', current_timestamp())";
      $result = $conn->query($sql);
      if ($result) {
        $signUP = true;
        header("Location: /W3school/Project/index.php?success=$signUP");
        exit;
      }
    } else {
      $showError = "Passwords do not match";
      header("Location: /W3school/Project/index.php?success=false&error=$showError");
      exit;
    }
  }
}
