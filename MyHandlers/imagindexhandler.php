<?php
session_start();
include('../databaseManagementSystem/connection.php');

$dbImage = "";
$directory = "../Images/assets";

$fileExtension = pathinfo($_FILES["fileInput"]["name"],PATHINFO_EXTENSION);
$filename = uniqid('hola',true) . $fileExtension;
$target_file = $directory . basename($filename);

if(isset($_POST["submit"])) {
    if(move_uploaded_file($_FILES["fileInput"]["tmp_name"], $target_file)){
        echo "Successfully uploaded";
        $dbImage = "../images/assets".$filename;
    }
    $check = getimagesize($dbImage);
    if($check !== false) {
    $log = $_SESSION['loginId'];
    $king = "SELECT * FROM Customers WHERE id = '$log'";
    $result = mysqli_query($conn, $king);
    if ($result && mysqli_num_rows( $result) > 0) {
        $sql = "UPDATE Customers
        SET images = '$dbImage'
        WHERE id = $log";
         if (mysqli_query($conn, $sql)) {
            // echo "Success";
            } else {
            $_SESSION['emailError'] = "There was an error";
            header("Location: ../imagindex.php");
            } 
    }


    } else{
        header("Location: ../imagindex.php");
    }
}?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <!-- <img src=<?php //echo $dbImage?>> -->
    <img id="selectedImage" src=<?php echo $dbImage?> style="max-width: 100%; max-height: 300px; margin-top: 10px;">

</body>

</html>