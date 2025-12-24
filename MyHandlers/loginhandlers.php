<?php
session_start();
include('../databaseManagementSystem/connection.php');

$_SESSION['emailError'] = $_SESSION['passwordError'] = $_SESSION['passwordErr'] = "";

if(isset($_POST['submit'])){
    $_SESSION['email'] = $_POST['email'];
    $_SESSION['password'] = $_POST['password'];

if(empty($_SESSION['email'])){
    $_SESSION['emailError'] = "Email is required";
} else if(!filter_var($_SESSION['email'], FILTER_VALIDATE_EMAIL)){
    $_SESSION['emailError'] = "Invalid email";
}

if(empty($_SESSION['password'])){
    $_SESSION['passwordError'] = "Password is required";
}

if($_SESSION['emailError'] == "" && $_SESSION['passwordError'] == ""){

    $email = trim(htmlspecialchars($_SESSION['email']));
    $password = trim(htmlspecialchars($_SESSION['password']));

    $sql = "SELECT * FROM Customers WHERE email = '$email'";
 
    $result = mysqli_query($conn, $sql);
    if ($result && mysqli_num_rows( $result) > 0) {
    $row = mysqli_fetch_assoc($result);
    if (password_verify($password, $row['pswd'])) {
        $_SESSION['loginId'] = $row['id'];
        header("Location:../index.php");
    } else{
        $_SESSION['passwordError'] = "Wrong Password";
        $_SESSION['passwordErr'] = "Forgot Password";
        header("Location:../login.php");
    }
    } else{
        $_SESSION['emailError'] = "Wrong Email";
        header("Location:../login.php");
    }
  } else {
    header("Location: ../login.php");
  }

//   sir what is this stuff used for
  strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

}

?>