<?php
session_start();
include('../databaseManagementSystem/connection.php');

$dbImage = "";
$directory = "../Images/assets";

$fileExtension = pathinfo($_FILES["fileInput"]["name"],PATHINFO_EXTENSION);
$filename = uniqid('hola',true) .'.' .$fileExtension;
$target_file = $directory . basename($filename);

$_SESSION['nameError'] = $_SESSION['emailError'] = $_SESSION['passwordError'] = "";

if(isset($_POST['submit'])){
    $_SESSION['name'] = $_POST['name'];
    $_SESSION['email'] = $_POST['email'];
    // $_SESSION['password'] = $_POST['password'];

    if(move_uploaded_file($_FILES["fileInput"]["tmp_name"], $target_file)){
        echo "Successfully uploaded";
        $dbImage = "images/assets" . $filename;
    }
    // $check = getimagesize($dbImage);
    // if($check !== false) {
        $log = $_SESSION['loginId'];
        $king = "SELECT * FROM Customers WHERE id = '$log'";
        $result = mysqli_query($conn, $king);
        if ($result && mysqli_num_rows( $result) > 0) {
        // die($dbImage);
        $row = mysqli_fetch_array($result);
        if(file_exists('../' . $row['Images'])){
            unlink('../' . $row['Images']);
        }
    }

        $sql = "UPDATE Customers
        SET images = '$dbImage'
        WHERE id = '$log'";
         if (mysqli_query($conn, $sql)) {
            // echo "Success";
            } else {
            $_SESSION['emailError'] = "There was an error";
            header("Location: ../edit.php");
            } 
    // }


    // } else{
    //     header("Location: ../edit.php");
    // }

    // if(move_uploaded_file($_FILES["fileInput"]["tmp_name"], $target_file)){
    //     $check = getimagesize($dbImage);
    //     if($check !== false) {
    //     $log = $_SESSION['loginId'];
    //     $king = "SELECT * FROM Customers WHERE id = '$log'";
    //     $result = mysqli_query($conn, $king);
    //     if ($result && mysqli_num_rows( $result) > 0) {
    //         $sql = "UPDATE Customers
    //         SET images = '$dbImage'
    //         WHERE id = $log";
    //          if (mysqli_query($conn, $sql)) {
    //             // echo "Success";
    //             $dbImage = "../images/assets".$filename;
    //             } else {
    //             $_SESSION['emailError'] = "There was an error";
    //             header("Location: ../edit.php");
    //             } 
    //     }
    
    
    //     } else{
    //         header("Location: ../edit.php");
    //     }
    // }
   

if(empty($_SESSION['name'])){    
    $_SESSION['nameError'] = "Name is required";
} else if(!preg_match('/^[a-zA-Z\s]+$/', $_SESSION['name'])){
    $_SESSION['nameError'] = "Name can only contain letters";
}


if(empty($_SESSION['email'])){
    $_SESSION['emailError'] = "Email is required";
} else if(!filter_var($_SESSION['email'], FILTER_VALIDATE_EMAIL)){
    $_SESSION['emailError'] = "Invalid email";
}

// if(empty($_SESSION['password'])){
//     $_SESSION['passwordError'] = "Password is required";
// } else if(strlen($_SESSION['password']) < 6){
//     $_SESSION['passwordError'] = "Password must be at least 6 characters";
// }

if($_SESSION['nameError'] == "" && $_SESSION['emailError'] == ""){

    $name = trim(htmlspecialchars($_SESSION['name']));
    $email = trim(htmlspecialchars($_SESSION['email']));
    // $password = trim(htmlspecialchars(password_hash($_SESSION['password'], PASSWORD_DEFAULT)));

    $king = "SELECT email FROM Customers WHERE email = '$email'";


    $result = mysqli_query($conn, $king);
    
    if ($result && mysqli_num_rows( $result) > 0) {
        $_SESSION['emailError'] = "Email already exists";
        header("Location:../edit.php");
    }



    if($_SESSION && isset($_SESSION['loginId'])){

        $log = $_SESSION['loginId'];

        $sql = "UPDATE Customers
        SET email = '$email', username = '$name'
        WHERE id = $log";

        if (mysqli_query($conn, $sql)) {
        header("Location: ../user.php");
        } else {
        $_SESSION['emailError'] = "There was an error";
        header("Location: ../edit.php");
        } 
        
        }

} else{
    header("Location: ../edit.php");
}

}
?>