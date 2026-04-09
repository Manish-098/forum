<?php
session_start();
require "public/_dbconnect.php";
// if ($_SERVER["REQUEST_METHOD"] == "POST") {
//   if (isset($_GET['success']) || $_GET['error'] == false) {
//     $success = $_GET['success'];
//     $error = $_GET['error'];
//   }
// }

?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Welcome to my Forum</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
  <?php
  require "public/_header.php";
  ?>





  <div id="slider" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="assest/img/slider1.jpg" class="d-block w-100" alt="...">
      </div>
      <div class="carousel-item">
        <img src="assest/img/slider2.jpg" class="d-block w-100" alt="...">
      </div>
      <div class="carousel-item">
        <img src="assest/img/slider3.jpg" class="d-block w-100" alt="...">
      </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#slider" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#slider" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>
  <main>
    <div class="container ">
      <h2 class="text-center">iDiscuss</h2>
      <div class="row m-auto">
        <!-- Iterate the card through loop -->
        <!-- Fetch all category from database -->
        <?php

        $sql = "SELECT * FROM `categary`";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
            $cat = $row['categoryname'];
            $desc = $row['description'];
            $id = $row["id"];

            echo '<div class="col-md-4 mb-2">
                    <div class="card" style="width: 18rem;">
                      <div class="card-body">
                        <h5 class="card-title"><a href="threadlist.php?threadlistid=' . $id . '" class="text-decoration-none">' . $cat . '</a></h5>
                        <p class="card-text">' . substr($desc, 0, 90) . '.....</p>
                        <a href="threadlist.php?threadlistid=' . $id . '" class="btn btn-primary">View Thread</a>
                      </div>
                    </div>
                  </div>';
          }
        }
        ?>
      </div>

    </div>
  </main>
  <?php
  require "public/_footer.php";
  ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>


</body>

</html>