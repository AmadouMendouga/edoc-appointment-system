<?php

    require __DIR__ . '/../lang/i18n.php';

    //learn from w3schools.com

    session_start();

    if(isset($_SESSION["user"])){
        if(($_SESSION["user"])=="" or $_SESSION['usertype']!='a'){
            header("location: ../login.php");
        }

    }else{
        header("location: ../login.php");
    }



    //import database
    include("../connection.php");



    if($_POST){
        //print_r($_POST);
        $result= $database->query("select * from webuser");
        $name=$_POST['name'];
        $nic=$_POST['nic'];
        $spec=$_POST['spec'];
        $email=$_POST['email'];
        $tele=$_POST['Tele'];
        $password=$_POST['password'];
        $cpassword=$_POST['cpassword'];

        if ($password==$cpassword){
            $error='3';

            $stmt = $database->prepare("select * from webuser where email=?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if($result->num_rows==1){
                $error='1';
            }else{
                $hashedpassword = password_hash($password, PASSWORD_BCRYPT);

                $stmt = $database->prepare("insert into doctor(docemail,docname,docpassword,docnic,doctel,specialties) values(?,?,?,?,?,?)");
                $stmt->bind_param("ssssss", $email, $name, $hashedpassword, $nic, $tele, $spec);
                $stmt->execute();

                $stmt = $database->prepare("insert into webuser values(?, 'd')");
                $stmt->bind_param("s", $email);
                $stmt->execute();

                $error= '4';

            }

        }else{
            $error='2';
        }




    }else{
        //header('location: signup.php');
        $error='3';
    }


    header("location: doctors.php?action=add&error=".$error);
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">
    <link rel="stylesheet" href="../css/main.css">
    <link rel="stylesheet" href="../css/admin.css">

    <title><?php echo t('Doctor'); ?></title>
    <style>
        .popup{
            animation: transitionIn-Y-bottom 0.5s;
        }
</style>
</head>
<body>
    <script src="../js/ui-effects.js" defer></script>
</body>
</html>