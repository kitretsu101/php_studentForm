<?php
require_once("db.php");

$query= "select * from student";

$result= mysqli_query($connection, $query);

$count= mysqli_num_rows($result);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Student List</title>
</head>
<body>
    <h1>View Students</h1>
    <a href="index.php">Register new student</a>
    <br><br>

    <?php if($count>0): ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Roll</th>
                <th>Dept</th>
            </tr>
            <?php
            while($row=mysqli_fetch_assoc($result)):
            ?>
            <tr>
                <td><?php echo $row["id"]; ?> </td>
                <td><?php echo $row["name"]; ?> </td>
                <td><?php echo $row["roll"]; ?> </td>
                <td><?php echo $row["dept"]; ?> </td>
                <td><?php echo $row["created_at"]; ?> </td>
            </tr>
            <?php endwhile; ?>
        </table>
        <?php endif; ?>
    
</body>
</html>