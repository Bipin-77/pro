<?php
require_once 'database_connection.php';

$abc = "SELECT * FROM students";
$result = $conn->query($abc);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Table</title>
</head>
<body>
    <?php
    require_once 'database_connection.php';
if(isset($_GET['message'])){
    echo '<h1 style="border:1px solid green; padding:5px;">'.$_GET['message'].'</h1>';
}
?>

<h1>Student Information</h1>

<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>Id</th>
        <th>Name</th>
        <th>Mobile</th>
        <th>Email</th>
        <th>Address</th>
        <th>Department</th>
        <th>Gender</th>
        <th>Active</th>
        <th>Photo</th>
        <th>Action</th>
    </tr>

    <?php
    $i = 1;
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>$i</td>";
        echo "<td>{$row['firstname']} {$row['lastname']}</td>";
        echo "<td>{$row['mobile']}</td>";
        echo "<td>{$row['email']}</td>";
        echo "<td>{$row['address']}</td>";
        echo "<td>{$row['department']}</td>";
        echo "<td>{$row['gender']}</td>";
        echo "<td>{$row['active']}</td>";
      echo "<td><img src='upload/{$row['image']}' width='100' height='100'></td>";
        echo "<td>
                <a href='update.php?id={$row['id']}'>Update</a> 
                <a href='delete.php?id={$row['id']}'\">Delete</a> 
            
              </td>";
        echo "</tr>";
        $i++;
    }
    ?>
</table>

</body>
</html>
