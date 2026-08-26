<?php

    session_start();

    if(isset($_SESSION["user"])){
        if(($_SESSION["user"])=="" or $_SESSION['usertype']!='a'){
            header("location: ../login.php");
        }

    }else{
        header("location: ../login.php");
    }
    
    
    if($_GET){
        //import database
        include("../connection.php");
        $id=$_GET["id"];
        $stmt001 = $database->prepare("select * from doctor where docid=?;");
        $stmt001->bind_param("i", $id);
        $stmt001->execute();
        $result001 = $stmt001->get_result();
        $email=($result001->fetch_assoc())["docemail"];
        $stmt1 = $database->prepare("delete from webuser where email=?;");
        $stmt1->bind_param("s", $email);
        $sql= $stmt1->execute();
        $stmt2 = $database->prepare("delete from doctor where docemail=?;");
        $stmt2->bind_param("s", $email);
        $sql= $stmt2->execute();
        //print_r($email);
        header("location: doctors.php");
    }


?>