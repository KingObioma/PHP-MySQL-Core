<?php
session_start();
include('../databaseManagementSystem/connection.php');

    if($_SESSION && isset($_SESSION['loginId'])){

        $log = $_SESSION['loginId'];

        $sql = "DELETE FROM Customers 
        WHERE id = $log";
       
        if(mysqli_query($conn, $sql)){
            header("Location:../index.php");
        }else{
        $_SESSION['emailError'] = "There was an error deleting ure account";
        header("Location:../delete.php");
        } 
        
        }
        session_destroy ();
        ?>