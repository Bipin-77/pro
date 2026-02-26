<?php
require_once 'database_connection.php';
$id=$_GET['id'];
$abc="SELECT * FROM students WHERE id=$id";
$result=$conn->query($abc); 
$row = $result->fetch_assoc();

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

   $abc="UPDATE  Students SET 
            firstname='$first', 
            lastname='$last',
            mobile='$mobile', 
            email='$email',
            address='$address',
            department='$department',
            gender='$gender',
            image='$photo',
            active='$active'
         WHERE id='$id'";
    if ($conn->query($abc) === TRUE) {    
           header('location:select.php?message=Record updated successfully');
        exit();
    }
   else {
         header('location:select.php?message=Error in updating record');
        exit();
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Module</title>
     <link rel="stylesheet" href="style.css">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
    <div class="container">
      <form method="post" action="" name="faculty" enctype="multipart/form-data">
            <div class="form-title">Faculty Module</div>
            <div class="input-name">
            <i class="fa fa-user"></i>
            <input type="text" placeholder="First Name" value="<?php echo $row['firstname']; ?>" class="name" name ="first">
            <span>
                <i class="fa fa-user"></i>
                <input type="text" placeholder="Last Name"value="<?php echo $row['lastname']; ?>" class="name" name ="last">
            </span>
        </div>
        <div class="input-email">
            <i class="fa fa-envelope email"></i>
            <input type="email" placeholder="Email" value="<?php echo $row['email']; ?>" class="text-name" name="email">
        </div>
        <div class="input-mobile">
            <i class="fa fa-phone mobile"></i>
            <input type="text" placeholder="Mobile Number" value="<?php echo $row['mobile']; ?>" class="text-name" name="mobile">
        </div>
        <div class="input-address">
            <i class="fa fa-address-card address"></i>
            <input type="text" placeholder="Address" value="<?php echo $row['address']; ?>" class="text-name" name="address">
        </div>
       <div class="input-department">
    <i class="fa fa-building department"></i>
    
    <input type="radio" name="r2" value="CSIT" id="CSIT" <?php if($row['department'] == 'CSIT') echo 'checked'; ?>>
    <label for="CSIT">CSIT</label>
    
    <input type="radio" name="r2" value="MANAGEMENT" id="MANAGEMENT" <?php if($row['department'] == 'MANAGEMENT') echo 'checked'; ?>>
    <label for="MANAGEMENT">MANAGEMENT</label>
    
    <input type="radio" name="r2" value="EDUCATION" id="EDUCATION" <?php if($row['department'] == 'EDUCATION') echo 'checked'; ?>>
    <label for="EDUCATION">EDUCATION</label>
</div>

<div class="input">
    <label>Gender</label>
    
    <input type="radio" name="r1" value="male" id="male" <?php if($row['gender'] == 'male') echo 'checked'; ?>>
    <label for="male">Male</label>
    
    <input type="radio" name="r1" value="female" id="female" <?php if($row['gender'] == 'female') echo 'checked'; ?>>
    <label for="female">Female</label>
</div>
        <div class="input-photo">
            <i class="fa fa-photo photo"></i>
            <input type="file" class="text-name"value="<?php echo $row['image']; ?>" name="photo">
        </div>
        <div class="active-status">
    <label>Active</label>
    
    <input type="radio" name="r3" value="Yes" id="yes" <?php if($row['active'] == 'Yes') echo 'checked'; ?>>
    <label for="yes">Yes</label>
    
    <input type="radio" name="r3" value="No" id="no" <?php if($row['active'] == 'No') echo 'checked'; ?>>
    <label for="no">No</label>
</div>

        <div class="input">
            <input type="submit" value="Update" class="btn">
        </div>
        </form>
    </div>

</body>
</html>