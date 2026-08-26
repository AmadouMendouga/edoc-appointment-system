<?php

    session_start();

    if(!isset($_SESSION["user"]) || $_SESSION["user"]=="" || $_SESSION['usertype']!='d'){
        header("location: ../login.php");
        exit;
    }

    //import database
    include("../connection.php");

    // The doctor can only ever edit their own record: resolve docid from the
    // logged-in session, never from a client-submitted id.
    $myemail = $_SESSION['user'];
    $stmt = $database->prepare("select docid from doctor where docemail=?");
    $stmt->bind_param("s", $myemail);
    $stmt->execute();
    $myrow = $stmt->get_result()->fetch_assoc();
    $id = $myrow ? $myrow['docid'] : null;

    if($_POST && $id){
        $name=$_POST['name'];
        $nic=$_POST['nic'];
        $spec=$_POST['spec'];
        $email=$_POST['email'];
        $tele=$_POST['Tele'];
        $password=$_POST['password'];
        $cpassword=$_POST['cpassword'];

        if ($password==$cpassword){
            $hashedpassword = password_hash($password, PASSWORD_BCRYPT);

            $stmt = $database->prepare("update doctor set docemail=?,docname=?,docpassword=?,docnic=?,doctel=?,specialties=? where docid=?");
            $stmt->bind_param("ssssssi", $email, $name, $hashedpassword, $nic, $tele, $spec, $id);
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
