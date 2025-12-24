<?php

include('connection.php');

$sql = "CREATE DATABASE MyHotel";
if (mysqli_query($conn, $sql)) {
  echo "Database created successfully";
} else {
  echo "Error creating database: " . mysqli_error($conn);
}

mysqli_close($conn);

?>