<?php
session_start();
$obioma = "";
$directory = "../IMGS/";

$fileExtension = pathinfo($_FILES['fileToUpload']['name'], PATHINFO_EXTENSION);
$fileName = uniqid('Kingfisher', true) . $fileExtension;
$targetFile = $directory . basename($fileName);

if(move_uploaded_file($_FILES['fileToUpload']['tmp_name'], $targetFile)){
    // header("../emmanuelHouse.php");
    header("Location:../emmanuelHouse.php");
    $obioma = $directory . $fileName;
} else {
    echo "Error uploading";
}

session_destroy();

?>