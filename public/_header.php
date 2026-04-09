<?php


echo '<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">iDiscuss</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#header" aria-controls="header" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="header">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="about.php">About</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Top Category
          </a>
          <ul class="dropdown-menu">';

$sql15 = "SELECT categoryname, id FROM `categary` LIMIT 3";

$result = $conn->query($sql15);
if ($result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    echo '<li><a class="dropdown-item" href="threadlist.php?threadlistid=' . $row['id'] . '">' . $row['categoryname'] . '</a></li>';
  }
}

// <li><a class="dropdown-item" href="#">Another action</a></li>


echo '</ul>
        </li>
        <li class="nav-item">
          <a class="nav-link " href="contact.php">Contact</a>
        </li>
      </ul>
      <form class="d-flex mx-2" role="search" method="get" action="search.php">
        <input class="form-control me-2" name="search" type="search" placeholder="Search" aria-label="Search" />
        <button class="btn btn-primary" type="submit">Search</button>
      </form>';

if (isset($_SESSION["loggedin"]) && $_SESSION['loggedin'] == true) {
  echo ' <p class=" fw-bold mx-1">Welcome ' . $_SESSION['useremail']
    . '</p> <button class="btn btn-success ml-2 mt-2 mt-md-0"><a href="/W3school/Project/public/_logout.php"    class="text-decoration-none text-white">Logout</a></button>';
} else {
  echo '<button class="btn btn-success ml-2 mt-2 mt-md-0" data-bs-toggle="modal" data-bs-target="#login">Login</button>
              <button class="btn btn-success mx-2 mt-2 mt-md-0" data-bs-toggle="modal" data-bs-target="#signup">Singup</button>';
}

// substr($_SESSION['useremail'], 0, stripos($_SESSION['useremail'], "@")) 

echo '</div>
  </div>
</nav>';

require "public/_login.php";
require "public/_signup.php";




if (isset($_GET['error'])) {
  echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
  <strong>danger!</strong>' . $_GET['error'] . '
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>';
}
