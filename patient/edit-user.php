<?php

    session_start();

    if(!isset($_SESSION["user"]) || $_SESSION["user"]=="" || $_SESSION['usertype']!='p'){
        header("location: ../login.php");
        exit;
    }

    //import database
    include("../connection.php");

    // The patient can only ever edit their own record: resolve pid from the
    // logged-in session, never from a client-submitted id.
    $myemail = $_SESSION['user'];
    $stmt = $database->prepare("select pid from patient where pemail=?");
    $stmt->bind_param("s", $myemail);
    $stmt->execute();
    $myrow = $stmt->get_result()->fetch_assoc();
    $id = $myrow ? $myrow['pid'] : null;

    if($_POST && $id){
        $name=$_POST['name'];
        $nic=$_POST['nic'];
        $address=$_POST['address'];
        $email=$_POST['email'];
        $tele=$_POST['Tele'];
        $password=$_POST['password'];
        $cpassword=$_POST['cpassword'];

        if ($password==$cpassword){
            $hashedpassword = password_hash($password, PASSWORD_BCRYPT);

            $stmt = $database->prepare("update patient set pemail=?,pname=?,ppassword=?,pnic=?,ptel=?,paddress=? where pid=?");
            $stmt->bind_param("ssssssi", $email, $name, $hashedpassword, $nic, $tele, $address, $id);
            $stmt->execute();

            $stmt = $database->prepare("update webuser set email=? where email=?");
            $stmt->bind_param("ss", $email, $myemail);
            $stmt->execute();

            $error= '4';

        }else{
            $error='2';
        }

    }else{
        $error='3';
    }

    header("location: settings.php?action=edit&error=".$error."&id=".$id);
    exit;
