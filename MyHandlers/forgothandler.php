<?php
session_start();
include('../databaseManagementSystem/connection.php');
include('../PHPMailer\PHPMailer-5.2-stable\PHPMailerAutoload.php');

$_SESSION['emailError'] = "";

if(isset($_POST['submit'])){
$_SESSION['email'] = $_POST['email'];

if(empty($_SESSION['email'])){
$_SESSION['emailError'] = "Email is required";
} else if(!filter_var($_SESSION['email'], FILTER_VALIDATE_EMAIL)){
$_SESSION['emailError'] = "Invalid email";
}

if($_SESSION['emailError'] == ""){

$email = trim(htmlspecialchars($_SESSION['email']));

$sql = "SELECT * FROM Customers WHERE email = '$email'";

$result = mysqli_query($conn, $sql);
if ($result && mysqli_num_rows( $result) > 0) {

$otp = rand(100000, 900000);


$mail = new PHPMailer;
// we use the arrow sign to call a method in an object 
$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';

$mail->SMTPAuth = true;
$mail->Username = 'kingobioma8@gmail.com';
$mail->Password = 'ebwfjnktjfexrgbn';
$mail->SMTPSecure = 'tls';
$mail->Port = 587;
$mail->setFrom('kingobioma8@gmail.com', 'myapp');
$mail->addAddress($email);
$mail->isHtml(true);
$mail->Subject = "Password Forgot";
$mail->Body = '
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Forgot Paswsword</title>
</head>
<body>
<p>
Ure Unique Code is ' .$otp.'
</p>    
</body>
</html>';

$mail->Send();
echo 'Take the user to where you want';
} else{
$_SESSION['emailError'] = "Wrong Email";
header("Location: ../forgot.php");
}
} else {
header("Location: ../forgot.php");
}

}
?>


<?php
  
//   // Generate a random 6-digit OTP
//   $otp = rand(100000, 999999);
  
//   // Store the OTP and timestamp in the database
//   // Replace 'your_db_connection' with your database connection code
//   $timestamp = time() + (15 * 60); // OTP valid for 15 minutes
//   $query = "UPDATE Customers SET otp = '$otp', otpTimestamp = '$timestamp' WHERE email = '$email'";
//   mysqli_query($conn, $query);
//   $to = $email;
//   $subject = 'Password Reset OTP';
//   $message = "Your OTP is: $otp";
//   $headers = 'From: webmaster@example.com';
  
//   mail($to, $subject, $message, $headers);
//   // Retrieve user details from the database
//   $query = "SELECT * FROM Customers WHERE email = '$email' AND otp = '$otp' AND otpTimestamp > " . time();
//   $result = mysqli_query($conn, $query);
  
//   if (mysqli_num_rows($result) > 0) {
//       // OTP is valid
//       // Allow the user to reset their password
//   } else {
//       // Invalid OTP or expired
//       // Ask the user to try again
//   }

//   ?>