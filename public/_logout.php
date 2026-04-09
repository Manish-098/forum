<?php


session_start();

echo "Logging out please wait";

session_unset();
session_destroy();


if (!isset($_SESSION['loggedin']) && $_SESSION != true) {
  header("location: /W3school/Project/index.php");
}
