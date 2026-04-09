<?php
session_start();
// session_start();
require "public/_dbconnect.php";

$userid = "";
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true) {
  $mail = $_SESSION['useremail'];
  $sql5 = "SELECT `sr` FROM `users` WHERE `user_email` = '$mail'";
  $result5 = $conn->query($sql5);
  if ($result5->num_rows > 0) {
    $row = $result5->fetch_assoc();
    $userid = $row['sr'];
  }
}


$id = $_GET['threadlistid'];
$success = false;

// echo $id;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $title = test_input($_POST['title']);
  $description = test_input($_POST['discription']);
  $sql3 = "INSERT INTO `threadlist` ( `title`, `tdesc`, `tcatid`, `tuserid`, `created`) VALUES ( '$title', '$description', '$id', '$userid', current_timestamp());";

  $insertdata = $conn->query($sql3);
  if ($insertdata) {
    $success = true;
  }
}

?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Welcome to my Forum</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

  <style>
    .ques {
      min-height: 333px;
    }
  </style>

</head>

<body>
  <?php
  require "public/_header.php";
  ?>
  <?php
  require "public/_login.php";
  ?>
  <?php
  require "public/_signup.php";
  ?>

  <?php
  if ($success) {
    echo '<div class="alert alert-success alert-dismissible fade show " role="alert" style="max-height:100px !important;">
  <strong>Success</strong> Your discussion topic is saved reply soon by other forum users
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>';
  }
  ?>

  <main>
    <div class="container my-4">
      <div class="p-5 mb-4 bg-body-tertiary rounded-3">
        <div class="container-fluid py-5">
          <?php

          $sql = "SELECT * FROM `categary` WHERE `id` = $id";
          $res = $conn->query($sql);
          if ($res->num_rows > 0) {
            $row = $res->fetch_assoc();
            $cat = $row['categoryname'];
            $desc = $row["description"];
          }
          ?>
          <h1 class=" fw-bold">Welcome to <?php echo $cat  ?> Forums</h1>
          <p class="col-md-8 "><?php echo $desc  ?></p>
          <hr>
          <p>
            Be Respectful, offensive language,
            Stay Relevant, No Spam/Self-Promotion,
            Respect Copyright,
            One Account, Report Issues,
            Act Legally </p>
        </div>
      </div>
    </div>
    <div class="container">
      <h2 class="my-2">Start Discussion</h2>
      <?php
      if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true) {
        echo '
      <form action="' .  $_SERVER["REQUEST_URI"] . '" method="post">
        <div class="mb-3">
          <label for="title" class="form-label">Title</label>
          <input type="text" class="form-control" id="title" name="title" aria-describedby="emailHelp">
          <div id="emailHelp" class="form-text">Keep your title as short and crips as possible</div>
        </div>
        <div class="mb-3">
          <label for="discription" class="form-label">Description</label>
          <textarea class="form-control" id="discription" name="discription" rows="3"> </textarea>
        </div>

        <button type="submit" class="btn btn-primary">Submit</button>
      </form>
    ';
      } else {
        echo "<p class='text-danger fw-bold fs-4 '>You are not logged in! please logged in to start discussion</p>";
      }

      ?>
    </div>


    <div class="container ques">
      <h2 class="my-2">Browse Question</h2>
      <?php
      $sqlt = "SELECT * FROM `threadlist` WHERE `tcatid` = $id";
      $result = $conn->query($sqlt);
      if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
          $tTitle = $row["title"];
          $tDesc = $row["tdesc"];
          $time = $row['created'];
          $userby = $row['tuserid'];

          $sql4 = "SELECT `user_email` FROM `users` WHERE `sr` = $userby";
          $result4 = $conn->query($sql4);
          $row4 = $result4->fetch_assoc();

          $mail = $row4['user_email'];
          echo '<div class="d-flex gap-2  align-items-center my-2">
        <img src="assest/img/user.jpg" width="74px" alt="user">
        <div>
        <a href="thread.php?threadid=' . $id . '&tuserid=' . $userby . '" class="text-decoration-none ">' . $tTitle . '</a>
            <div>
              ' . $tDesc . '
            </div>
            <div> <b>posted by: ' . $mail  . '  at ' .  $time . '</b> <span></span></div>
              
         </div>
        
        
      </div>';
        }
      } else {
        echo '<div class="container my-4">
      <div class=" h-50 w-50 bg-info p-4">
        <p class="display-5">No Threads Found</p>
        <p class="fs-4">Be the first person to ask question</p>
      </div>
    </div>';
      }

      // This is for email id
      //  substr($mail, 0, stripos($mail, "@"))
      ?>
    </div>

  </main>
  <?php
  require "public/_footer.php";

  function test_input($data)
  {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
  }
  ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</body>

</html>