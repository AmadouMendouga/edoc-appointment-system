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

        $email=$_POST['useremail'];
        $password=$_POST['userpassword'];

        $error='<label for="promter" class="form-label"></label>';

        $stmt = $database->prepare("select usertype from webuser where email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows==1){
            $utype=$result->fetch_assoc()['usertype'];

            if ($utype=='p'){
                $stmt = $database->prepare("select ppassword from patient where pemail=?");
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $row = $stmt->get_result()->fetch_assoc();

                if ($row && password_verify($password, $row['ppassword'])){

                    //   Patient dashbord
                    $_SESSION['user']=$email;
                    $_SESSION['usertype']='p';

                    header('location: patient/index.php');

                }else{
                    $error='<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">' . t('Wrong credentials: Invalid email or password') . '</label>';
                }

            }elseif($utype=='a'){
                $stmt = $database->prepare("select apassword from admin where aemail=?");
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $row = $stmt->get_result()->fetch_assoc();

                if ($row && password_verify($password, $row['apassword'])){

                    //   Admin dashbord
                    $_SESSION['user']=$email;
                    $_SESSION['usertype']='a';

                    header('location: admin/index.php');

                }else{
                    $error='<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">' . t('Wrong credentials: Invalid email or password') . '</label>';
                }


            }elseif($utype=='d'){
                $stmt = $database->prepare("select docpassword from doctor where docemail=?");
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $row = $stmt->get_result()->fetch_assoc();

                if ($row && password_verify($password, $row['docpassword'])){

                    //   doctor dashbord
                    $_SESSION['user']=$email;
                    $_SESSION['usertype']='d';
                    header('location: doctor/index.php');

                }else{
                    $error='<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">' . t('Wrong credentials: Invalid email or password') . '</label>';
                }

            }

        }else{
            $error='<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">' . t('We cant found any acount for this email.') . '</label>';
        }






        
    }else{
        $error='<label for="promter" class="form-label">&nbsp;</label>';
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
    <link rel="stylesheet" href="css/login.css">

    <title><?php echo t('Login'); ?></title>



</head>
<body>

    <div style="position: absolute; top: 20px; right: 30px;">
        <?php lang_switcher(); ?>
    </div>

    <center>
    <div class="container spotlight-card">
        <table border="0" style="margin: 0;padding: 0;width: 60%;">
            <tr>
                <td>
                    <p class="header-text"><?php echo t('Welcome Back!'); ?></p>
                </td>
            </tr>
        <div class="form-body">
            <tr>
                <td>
                    <p class="sub-text"><?php echo t('Login with your details to continue'); ?></p>
                </td>
            </tr>
            <tr>
                <form action="" method="POST" >
                <td class="label-td">
                    <label for="useremail" class="form-label"><?php echo t('Email:'); ?> </label>
                </td>
            </tr>
            <tr>
                <td class="label-td">
                    <input type="email" name="useremail" class="input-text" placeholder="<?php echo t('Email Address'); ?>" required>
                </td>
            </tr>
            <tr>
                <td class="label-td">
                    <label for="userpassword" class="form-label"><?php echo t('Password:'); ?> </label>
                </td>
            </tr>

            <tr>
                <td class="label-td">
                    <input type="Password" name="userpassword" class="input-text" placeholder="<?php echo t('Password'); ?>" required>
                </td>
            </tr>


            <tr>
                <td><br>
                <?php echo $error ?>
                </td>
            </tr>

            <tr>
                <td>
                    <input type="submit" value="<?php echo t('Login'); ?>" class="login-btn btn-primary btn">
                </td>
            </tr>
        </div>
            <tr>
                <td>
                    <br>
                    <label for="" class="sub-text" style="font-weight: 280;"><?php echo t("Don't have an account?"); ?> </label>
                    <a href="signup.php" class="hover-link1 non-style-link"><?php echo t('Sign Up'); ?></a>
                    <br><br><br>
                </td>
            </tr>
                        
                        
    
                        
                    </form>
        </table>

    </div>
</center>
    <script src="js/ui-effects.js" defer></script>
</body>
</html>
