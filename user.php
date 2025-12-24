<?php
session_start();
include('databaseManagementSystem/connection.php');
include('MyHandlers/initialsGenerator.php');

    if($_SESSION && isset($_SESSION['loginId'])){

        $log = $_SESSION['loginId'];
        $sql = "SELECT * FROM Customers WHERE id = '$log'";
    
        $result = mysqli_query($conn, $sql);
        if ($result && mysqli_num_rows( $result) > 0) {
        $row = mysqli_fetch_assoc($result);
        } else {
        header("Location:../login.php");
        }}
        if($row['Images'] == NULL){
        $avatar = initialize($row['username']);
        } else {
        $avatar = $row['Images'];
        }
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
    <!-- Option 1: Include in HTML -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.3.0/font/bootstrap-icons.css">
    <title>Hello, world!</title>
    <style>
    .buhari {
        width: 500px;
        box-shadow: 5px 5px 5px 10px #888888;
        padding-bottom: 0.03px;
        position: relative;
    }

    /* .welink {
        text-decoration: none;
    } */

    .myicon {
        position: absolute;
        top: 10px;
        left: 420px;
    }

    .userimage {
        width: 100px;
        height: 100px;
        border-radius: 50px;
        border: 2px solid transparent;
    }

    .loginInput {
        width: 300px;
    }

    .loginContainer {
        display: flex;
        flex-direction: column;
        align-items: center;
        width: 400px;
        height: 100%;
        padding: 0px 10px 10px 10px;
        border: 2px solid black;
    }
    </style>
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
            </div>
        </div>
    </nav>



    <div class="container buhari text-center my-5 pt-5 px-5 bg-warning text-dark">

        <?php echo '<img src="'. $avatar .'" class="userimage">' ?>
        <h3>
            <?php    
if($_SESSION && isset($_SESSION['loginId'])){

$log = $_SESSION['loginId'];
$sql = "SELECT * FROM Customers WHERE id = '$log'";

$result = mysqli_query($conn, $sql);
if ($result && mysqli_num_rows( $result) > 0) {
$row = mysqli_fetch_assoc($result);
echo $row['username'] . "<br/>";
echo $row['email'] . "<br/>";
} else {
header("Location:../login.php");
}}?>
        </h3>

        <!-- <div class="btn-group my-1">
            <a href="edit.php" class="btn btn-warning active" name="sure" aria-current="page">Edit</a>
        </div> -->
        <div class="myicon">
            <a href="edit.php" name="sure" class="welink" aria-current="page"><i
                    class="bi bi-pencil-square text-dark fs-3"></i></a>
        </div>
        <footer class="mt-5 mb-4 text-center">
            <a href="#" class="btn btn-dark disabled text-warning" name="sure" aria-current="page">
                <?php    
if($_SESSION && isset($_SESSION['loginId'])){

$log = $_SESSION['loginId'];
$sql = "SELECT * FROM Customers WHERE id = '$log'";

$result = mysqli_query($conn, $sql);
if ($result && mysqli_num_rows( $result) > 0) {
$row = mysqli_fetch_assoc($result);
// echo $row['email'] . "<br/>";

echo "Joined On: " . date("D/m/y h:ia", strtotime($row['created_at']));
} else {
header("Location:../login.php");
}}?>
            </a>
        </footer>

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