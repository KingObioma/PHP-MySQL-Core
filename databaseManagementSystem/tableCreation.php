<?php
include('connection.php');

$sql = "CREATE TABLE Customers (
    id INT(11) UNSIGNED AUTO_INCREMENT,
    username VARCHAR(30) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    pswd VARCHAR(255) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIME,
    PRIMARY KEY (id)
    )";
    
    if (mysqli_query($conn, $sql)) {
      echo "Table MyGuests created successfully";
    } else {
      echo "Error creating table: " . mysqli_error($conn);
    }
    
    mysqli_close($conn);
?>


<!-- Never forget that the last line of a mysql command in a parenthesis shouldn't contain a comma.
and primary key is a way to create a unique id for all the different customers in here to makesure that two customers dont have the same id -->


<!-- In as much as u can define a primary key here. some programmers decide to do it down on the last line. -->





<!-- big int can allow much more numbers than int(just choose the one that makes sense in your direct situation)  -->
<!-- INT(6) -> this doesnt necessarily mean that the column cannot contain morethan 6 characters, it just defines the width to show only six characters meaning that if u put morethan 6, only 6 will be seen  -->

<!-- We use signed when we want to also allow negative numbers and unsigned vice versa thus INT(11) UNSIGNED -->

<!-- Floats are numbers that can contain decimal points -->
<!--  Double can contain more decimal points than floats so just like int is to bigint floats is to double-->

<!-- varchar are string characters which has a default parenthesis of 1 which is meaningless so therefore the parenthesis must be defined unlike int that has a default of 11. Varchar cannot contain morethan the defined number given in the parenthesis 255 is the maximum for some databases -->

<!--TEXT can allow much more characters than varchar just as bigint is to int it is used for things like blog-post and so on.....  -->

<!-- NOT NULL when given to any column means that we dont want that column to be empty simply said; NULL means empty therefore not null means not empty -->