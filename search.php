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

  <style>
    .search {
      min-height: 75vh;
    }
  </style>

</head>

<body>
  <?php
  require "public/_header.php";
  ?>

  <main>
    <div class="container my-4 search">
      <h2 class="py-3">Search Results for <em>
          <q><?php echo $_GET['search']; ?></q>
        </em></h2>

      <?php
      $sql = "SELECT * FROM `threadlist` WHERE MATCH (title, tdesc) against('$_GET[search]')";

      $result = $conn->query($sql);

      if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
          $title = $row['title'];
          $description = $row['tdesc'];
          $tid = $row["tid"];
          $userby = $row['tuserid'];

          echo '<div class="result my-2">
            <h4>' . $title . '</h4>
            <p>' . $description . '</p>
          </div>';
        }
      } else {
        echo '<div class="container my-4">
      <div class=" h-50 w-50 bg-info p-4">
        <p class="display-5">No Results Found</p>
        <p class="fs-4">
        <ul>
        <li>Make sure that all words are spelled correctly.</li>
        <li>Try different keywords.</li>
        <li>Try more general keywords.</li>
        <li>Try fewer keywords.</li>
        </ul>
        </p>
      </div>
    </div>';
      }

      ?>

    </div>
  </main>
  <?php
  require "public/_footer.php";
  ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</body>

</html>