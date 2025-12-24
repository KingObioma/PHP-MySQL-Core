<?php
session_start();
include('databaseManagementSystem/connection.php');

?>
<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <style>
    .buhari {
        width: 500px;
    }
    </style>
    <title>Hello, world!</title>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Navbar</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="index.php">Home</a>
                    </li>
                    <?php if($_SESSION && isset($_SESSION['loginId'])){?>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">logout</a>
                    </li>
                    <?php }else{?><li class="nav-item">
                        <a class="nav-link" href="register.php">Register</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Log-In</a>
                    </li>

                    <?php }?>
                </ul>
                <ul class="ms-auto navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active fw-bold lead" href="user.php"><?php 
                        if($_SESSION && isset($_SESSION['loginId'])){

                            $log = $_SESSION['loginId'];

                            $sql = "SELECT * FROM Customers WHERE id = '$log'";

                            $result = mysqli_query($conn, $sql);
                            if ($result && mysqli_num_rows( $result) > 0) {
                                $row = mysqli_fetch_assoc($result);
                                echo $row['username'];
                            } else {
                                header("Location:../login.php");
                            }
                            
                        }
                        ?></a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container buhari text-center my-5 p-5 text-warning bg-dark">
        <h3><?php    
if($_SESSION && isset($_SESSION['loginId'])){

$log = $_SESSION['loginId'];
$sql = "SELECT * FROM Customers WHERE id = '$log'";

$result = mysqli_query($conn, $sql);
if ($result && mysqli_num_rows( $result) > 0) {
$row = mysqli_fetch_assoc($result);
echo $row['username'] . "</br>" . ' Are you sure you want your account deleted?' ;
} else {
header("Location: user.php");
}}?></h3>

        <div class="btn-group my-3">
            <a href="MyHandlers/deletehandler.php" class="btn btn-warning active" name="delete"
                aria-current="page">Delete!!</a>
            <a href="edit.php" class="btn btn-warning" aria-current="page">Never Mind!</a>
        </div>



    </div>





    <!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>

    <!-- Option 2: Separate Popper and Bootstrap JS -->
    <!--
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    -->
</body>

</html>