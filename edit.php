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
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.3.0/font/bootstrap-icons.css">

        <style>
        .loginInput {
            width: 300px;
        }

        .myicon {
            position: absolute;
            top: 120px;
            left: 240px;
        }

        .loginContainer {
            display: flex;
            flex-direction: column;
            position: relative;
            align-items: center;
            width: 400px;
            height: 100%;
            padding: 0px 10px 10px 10px;
            border: 2px solid black;
            box-shadow: 5px 5px 5px 10px #888888;
        }

        .onGod {
            border: 4px solid rgb(255, 179, 0);
            border-radius: 150px;
        }

        .userimage {
            width: 150px;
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

        <div class="container-fluid my-5 loginContainer bg-dark text-warning">
            <h2 class="my-3">
                Edit Profile!!
            </h2>
            <div class="onGod">
                <?php echo "<img src= . $avatar . class='userimage'>";?> </div>



            <form action="MyHandlers/edithandler.php" method="post" enctype="multipart/form-data">
                <input type="file" id="people" name="fileInput">

                <div class="myicon">
                    <a href="edit.php" name="sure" class="welink" aria-current="page" onclick="
                    document.getElementById('people').click();
                    "><i class="bi bi-pencil-fill text-warning fs-3"></i></a>
                </div>

                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Email address</label>
                    <input value="
    <?php    
    if($_SESSION && isset($_SESSION['loginId'])){

    $log = $_SESSION['loginId'];
    $sql = "SELECT * FROM Customers WHERE id = '$log'";

    $result = mysqli_query($conn, $sql);
    if ($result && mysqli_num_rows( $result) > 0) {
    $row = mysqli_fetch_assoc($result);
    echo $row['email'];
    } else {
    header("Location:../login.php");
    }}?>
    " type="email" name="email" class="form-control loginInput" id="exampleInputEmail1" aria-describedby="emailHelp">
                    <div id="emailHelp" class="form-text text-warning">We'll never share your email with anyone
                        else.</div>
                </div>
                <div class="mb-1">
                    <label for="exampleInputEmail1" class="form-label">Full Name</label>
                    <input value="<?php ?>" name="name" class="form-control loginInput" id="exampleInputEmail1">
                    <span class="text-danger"> <?php if($_SESSION && isset($_SESSION['nameError'])){
    echo $_SESSION['nameError'];} ?> </span>
                    <div><a class="text-danger" href="delete.php">Delete Account instead</a></div>
                </div>
                <button type="submit" class="btn btn-warning my-3" name="submit">Save Changes</button>
            </form>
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