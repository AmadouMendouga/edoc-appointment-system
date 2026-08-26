<?php

require __DIR__ . '/lang/i18n.php';

//learn from w3schools.com
//Unset all the server side variables

session_start();

$_SESSION["user"]="";
$_SESSION["usertype"]="";

// Set the new timezone
date_default_timezone_set('Asia/Kolkata');
$date = date('Y-m-d');

$_SESSION["date"]=$date;


//import database
include("connection.php");





if($_POST){

    $result= $database->query("select * from webuser");

    $fname=$_SESSION['personal']['fname'];
    $lname=$_SESSION['personal']['lname'];
    $name=$fname." ".$lname;
    $address=$_SESSION['personal']['address'];
    $nic=$_SESSION['personal']['nic'];
    $dob=$_SESSION['personal']['dob'];
    $email=$_POST['newemail'];
    $tele=$_POST['tele'];
    $newpassword=$_POST['newpassword'];
    $cpassword=$_POST['cpassword'];

    if ($newpassword==$cpassword){
        $sqlmain= "select * from webuser where email=?;";
        $stmt = $database->prepare($sqlmain);
        $stmt->bind_param("s",$email);
        $stmt->execute();
        $result = $stmt->get_result();
        if($result->num_rows==1){
            $error='<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">' . t('Already have an account for this Email address.') . '</label>';
        }else{
            $hashedpassword = password_hash($newpassword, PASSWORD_BCRYPT);

            $stmt = $database->prepare("insert into patient(pemail,pname,ppassword,paddress,pnic,pdob,ptel) values(?,?,?,?,?,?,?)");
            $stmt->bind_param("sssssss", $email, $name, $hashedpassword, $address, $nic, $dob, $tele);
            $stmt->execute();

            $stmt = $database->prepare("insert into webuser values(?, 'p')");
            $stmt->bind_param("s", $email);
            $stmt->execute();

            //print_r("insert into patient values($pid,'$email','$fname','$lname','$newpassword','$address','$nic','$dob','$tele');");
            $_SESSION["user"]=$email;
            $_SESSION["usertype"]="p";
            $_SESSION["username"]=$fname;

            header('Location: patient/index.php');
            $error='<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;"></label>';
        }

    }else{
        $error='<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">' . t('Password Conformation Error! Reconform Password') . '</label>';
    }




}else{
    //header('location: signup.php');
    $error='<label for="promter" class="form-label"></label>';
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/animations.css">
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/signup.css">

    <title><?php echo t('Create Account'); ?></title>
    <style>
        .container{
            animation: transitionIn-X 0.5s;
        }
    </style>
</head>
<body>
    <div style="position: absolute; top: 20px; right: 30px;">
        <?php lang_switcher(); ?>
    </div>
    <center>
    <div class="container spotlight-card">
        <table border="0" style="width: 69%;">
            <tr>
                <td colspan="2">
                    <p class="header-text"><?php echo t("Let's Get Started"); ?></p>
                    <p class="sub-text"><?php echo t("It's Okey, Now Create User Account."); ?></p>
                </td>
            </tr>
            <tr>
                <form action="" method="POST" >
                <td class="label-td" colspan="2">
                    <label for="newemail" class="form-label"><?php echo t('Email:'); ?> </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input type="email" name="newemail" class="input-text" placeholder="<?php echo t('Email Address'); ?>" required>
                </td>

            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="tele" class="form-label"><?php echo t('Mobile Number:'); ?> </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input type="tel" name="tele" class="input-text"  placeholder="ex: 0712345678" pattern="[0]{1}[0-9]{9}" >
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="newpassword" class="form-label"><?php echo t('Create New Password:'); ?> </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input type="password" name="newpassword" class="input-text" placeholder="<?php echo t('New Password'); ?>" required>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="cpassword" class="form-label"><?php echo t('Conform Password:'); ?> </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input type="password" name="cpassword" class="input-text" placeholder="<?php echo t('Conform Password'); ?>" required>
                </td>
            </tr>

            <tr>

                <td colspan="2">
                    <?php echo $error ?>

                </td>
            </tr>

            <tr>
                <td>
                    <input type="reset" value="<?php echo t('Reset'); ?>" class="login-btn btn-primary-soft btn" >
                </td>
                <td>
                    <input type="submit" value="<?php echo t('Sign Up'); ?>" class="login-btn btn-primary btn">
                </td>

            </tr>
            <tr>
                <td colspan="2">
                    <br>
                    <label for="" class="sub-text" style="font-weight: 280;"><?php echo t('Already have an account?'); ?> </label>
                    <a href="login.php" class="hover-link1 non-style-link"><?php echo t('Login'); ?></a>
                    <br><br><br>
                </td>
            </tr>

                    </form>
            </tr>
        </table>

    </div>
</center>
    <script src="js/ui-effects.js" defer></script>
</body>
</html>
