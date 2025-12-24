<?php
session_start();
include('../databaseManagementSystem/connection.php');

$_SESSION['nameError'] = $_SESSION['emailError'] = $_SESSION['passwordError'] = "";

if(isset($_POST['submit'])){
    $_SESSION['name'] = $_POST['name'];
    $_SESSION['email'] = $_POST['email'];
    $_SESSION['password'] = $_POST['password'];
    
if(empty($_SESSION['email'])){
    $_SESSION['emailError'] = "Email is required";
} else if(!filter_var($_SESSION['email'], FILTER_VALIDATE_EMAIL)){
    $_SESSION['emailError'] = "Invalid email";
}

if(empty($_SESSION['name'])){    
    $_SESSION['nameError'] = "Name is required";
} else if(!preg_match('/^[a-zA-Z\s]+$/', $_SESSION['name'])){
    $_SESSION['nameError'] = "Name can only contain letters";
}

if(empty($_SESSION['password'])){
    $_SESSION['passwordError'] = "Password is required";
} else if(strlen($_SESSION['password']) < 6){
    $_SESSION['passwordError'] = "Password must be at least 6 characters";
}

// Soo basically we are saying that if there are no errors at all then we trim and change all the users input to normal characters and also check if the email exists in our database....

if(empty($_SESSION['nameError']) && empty($_SESSION['emailError']) && empty($_SESSION['passwordError'])){
      
    $name = trim(htmlspecialchars($_SESSION['name']));
    $email = trim(htmlspecialchars($_SESSION['email']));
    $password = trim(htmlspecialchars(password_hash($_SESSION['password'], PASSWORD_DEFAULT)));

    $king = "SELECT email FROM Customers WHERE email = '$email'";
 

    $result = mysqli_query($conn, $king);
    
    if ($result && mysqli_num_rows( $result) > 0) {
        $_SESSION['emailError'] = "Email already exists";
        header("Location:../register.php");    
    } else{
    $sql = "INSERT INTO Customers (id, username, email, pswd)
    VALUES (NULL, '$name', '$email', '$password')";

    if (mysqli_query($conn, $sql)) {
        header("Location: ../login.php");
    }}
} else{
    header("Location: ../register.php");
}

}

?>