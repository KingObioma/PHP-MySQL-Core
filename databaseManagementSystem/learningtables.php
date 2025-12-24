<?php
include('connection.php');

$sql = "CREATE TABLE Comments (
    id INT(11) NOT NULL AUTO_INCREMENT,
    username VARCHAR(30) NOT NULL,
    comment_text TEXT NOT NULL,
    -- As u have noticed we have just used text here instead of varchar cause we are expecting a comment which is normally much longer than a varchar
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    Customers_id INT(11),
    PRIMARY KEY (id),
    FOREIGN KEY (customers_id) REFERENCES Customers (id) ON DELETE SET NULL
    )";
    
    if (mysqli_query($conn, $sql)) {
      echo "Table MyGuests created successfully";
    } else {
      echo "Error creating table: " . mysqli_error($conn);
    }
    
    mysqli_close($conn);




?>