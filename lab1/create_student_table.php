<?php
require_once 'database_connection.php';
$sql= "CREATE TABLE students(
    id INT(6) AUTO_INCREMENT PRIMARY KEY,
    firstname VARCHAR(25) NOT NULL,
    lastname VARCHAR(25) NOT NULL,
    mobile VARCHAR(15) NOT NULL,
    email VARCHAR(50) NOT NULL,
    address VARCHAR(100) NOT NULL,
    department VARCHAR(30) NOT NULL,
    gender VARCHAR(5) NOT NULL,
    image VARCHAR(255) NOT NULL,
    active VARCHAR(10) NOT NULL)";
if ($conn->query($sql) === TRUE) {
    echo "Table students created successfully";
} else {
    echo "" . $conn->error;
}
    ?>