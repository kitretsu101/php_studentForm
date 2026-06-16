<?php

$connection= mysqli_connect("localhost", "root", "", "labPrac_db", 4306);

if(!$connection){
    die("Connection failed: " . mysqli_connect_error());
}

?>
