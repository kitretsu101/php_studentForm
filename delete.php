<?php
    
    require_once("db.php");



    if(isset($_REQUEST["id"])){
        $del_id=$_REQUEST["id"];

        $delete_query= "delete from student where id=$del_id";

        $result=mysqli_query($connection, $delete_query);

        if($result){
            header("Location: view.php");

        }else{
            echo "Failed";
        }
    } else{
        header("Location: view.php");
    }

    mysqli_close($connection);
?>