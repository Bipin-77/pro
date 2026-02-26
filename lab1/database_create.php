<?php
require_once 'database_connection.php';
$sql = "Create database myphp";
if($conn->query($sql)== true){
    echo' Database created successfully';
}
else{
    echo" Error".$conn->error;
}
?>