<?php
if(isset($_GET['id'])){
    include_once 'database_connection.php';
    $id=$_GET['id'];
    $abc="DELETE from students where id = $id";
    if($conn->query($abc)===TRUE){
        header('location:select.php?message=Record deleted succesfully');
        exit();
    }
    else{
       header('location:select.php?message= error Record deletion failed');
        exit();
    }
}
?>