<?php
session_start();
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <style>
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
        box-shadow: 5px 5px 5px 10px #888888;
    }

    .tinubu {
        color: rgb(251, 231, 165);
    }

    @media screen and (max-width: 768px) and (min-width: 338px) {
        .loginInput {
            width: 200px;
        }

        .loginContainer {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 300px;
            height: 100%;
            margin-top: 90px;
            padding: 0px 10px 10px 10px;
            border: 2px solid black;
            box-shadow: 5px 5px 5px 10px #888888;
        }
    }

    @media screen and (max-width: 768px) and (min-width: 270px) {
        .loginInput {
            width: 150px;
        }

        .loginContainer {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 200px;
            height: 100%;
            margin-top: 90px;
            padding: 0px 10px 10px 10px;
            border: 2px solid black;
            box-shadow: 5px 5px 5px 10px #888888;
        }
    }
    </style>
    <title>Hello, world!</title>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">MyHotel</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="register.php">Register</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Log-In</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>


    <div class="container-fluid mt-5 loginContainer bg-dark text-warning">
        <h2 class="my-3">
            Enroll Now!!
        </h2>
        <form action="MyHandlers/registerhandler.php" method="post">
            <div class="mb-1">
                <label for="exampleInputEmail1" class="form-label">Email address</label>
                <input type="email" name="email" class="form-control loginInput" id="exampleInputEmail1"
                    aria-describedby="emailHelp" required>
                <span class="text-danger"> <?php if($_SESSION && isset($_SESSION['emailError'])){
                        echo $_SESSION['emailError'];} ?> </span>
            </div>
            <div class="mb-1">
                <label for="exampleInputEmail1" class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control loginInput" id="exampleInputEmail1" required>

                <span class="text-danger"> <?php if($_SESSION && isset($_SESSION['nameError'])){
                        echo $_SESSION['nameError'];} ?> </span>
            </div>

            <div class="mb-1">
                <label for="exampleInputPassword1" class="form-label">Password</label>
                <input type="password" name="password" class="form-control loginInput" id="exampleInputPassword1"
                    required>
                <div id="emailHelp" class="form-text text-warning">Password must be at least 6 characters.
                </div>
                <span class="text-danger"> <?php if($_SESSION && isset($_SESSION['passwordError'])){
                        echo $_SESSION['passwordError'];} ?> </span>
            </div>
            <button type="submit" class="btn btn-warning my-3" name="submit">Submit</button>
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
<?php

session_destroy();

?>