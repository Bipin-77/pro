<?php
require_once 'database_connection.php';
if(isset($_POST['first'])){
    $first = $_POST['first'];
    $last = $_POST['last'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $address = $_POST['address'];
    $department =$_POST['r2'];
    $gender =$_POST['r1'];
    $active=$_POST['r3'];
    $photo = $_FILES['photo']['name'];
    $a = $_FILES['photo']['size'];
    $b = $_FILES['photo']['type'];
    $c = $_FILES['photo']['error'];
    $d = $_FILES['photo']['tmp_name'];
    $uploadOk = 1;
    $error_message = "";
    $allowed_types = array('jpg','png','jpeg');
    
    $file_ext = strtolower(pathinfo($photo, PATHINFO_EXTENSION));
    if(!in_array($file_ext, $allowed_types)){
        $uploadOk = 0;
        $error_message = "File type is not allowed <br>";
    }
    if($a > 1024*1024){
        $uploadOk = 0;
        $error_message = "File size is greater than 1 MB <br>";
    }
    $target_directory = "upload/";
    $target_file = $target_directory . basename($_FILES["photo"]["name"]);
    if ($uploadOk == 1){
        if(move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)){
            echo '';
        }
        else {
            echo $error_message;
        }
    }
    else {
        $error_message = "Error uploading file <br>";
        echo $error_message;
    }
    
 $abc= "INSERT INTO Students (firstname, lastname, mobile, email, address, department ,gender, image,active ) VALUES ('$first', '$last',  '$mobile', '$email', '$address', '$department', '$gender', '$photo','$active')";
        if ($conn->query($abc) === TRUE) {
            header('location:select.php?message=New record created successfully');
    }
   else {
         header('location:select.php?message=Error in updating record');
        exit();
    }
}
?>