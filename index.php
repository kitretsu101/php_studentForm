<?php
require_once("db.php");

$last_student="";

if(isset($_COOKIE["last_student"])){
    $last_student= $_COOKIE["last_student"];
}

$message="";

if(isset($_POST["submit"])){
    $name=$_POST["name"];
    $roll=$_POST["roll"];
    $dept=$_POST["dept"];

    $sql= "insert into student (name,roll,dept) values ('$name','$roll', '$dept')";

    $result= mysqli_query($connection, $sql);

    if($result){
        $message="Added";
        setcookie("last_student", $name, time()+3600, "/");
        $last_student=$name;
    }else {
        $message="Failed";
    }
}

mysqli_close($connection);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    
    <title>Student Management</title>
</head>
<body>
    <h1>Student Management </h1>
    <?php if($last_student !=""): ?>
        <p>Last Student:  <?php echo $last_student; ?> </p>
    <?php endif; ?>

    <?php if($message!=""): ?>
        <p> <?php echo $message; ?> </p>
    <?php endif; ?>

    <form method="post" action="index.php">
        <label >Full name: </label>
        <input type="text" name="name" placeholder="e.g. Plabon Barua" required>
        <label >Roll: </label>
        <input type="text" name="roll" placeholder="e.g. 2207101" required>
        <label >Department: </label>
        <input type="text" name="dept" placeholder="e.g. CSE" required>
        <button type="submit" name="submit">Add Student</button>
    </form>
    <br>
    <a href="view.php">View Students</a>
    <a href="login.php">Login</a>
</body>
</html>
