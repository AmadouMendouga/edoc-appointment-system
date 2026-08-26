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



if($_POST){



    $_SESSION["personal"]=array(
        'fname'=>$_POST['fname'],
        'lname'=>$_POST['lname'],
        'address'=>$_POST['address'],
        'nic'=>$_POST['nic'],
        'dob'=>$_POST['dob']
    );


    header("location: create-account.php");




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

    <title><?php echo t('Sign Up'); ?></title>

</head>
<body>
    <div style="position: absolute; top: 20px; right: 30px;">
        <?php lang_switcher(); ?>
    </div>
    <center>
    <div class="container spotlight-card">
        <table border="0">
            <tr>
                <td colspan="2">
                    <p class="header-text"><?php echo t("Let's Get Started"); ?></p>
                    <p class="sub-text"><?php echo t('Add Your Personal Details to Continue'); ?></p>
                </td>
            </tr>
            <tr>
                <form action="" method="POST" >
                <td class="label-td" colspan="2">
                    <label for="name" class="form-label"><?php echo t('Name:'); ?> </label>
                </td>
            </tr>
            <tr>
                <td class="label-td">
                    <input type="text" name="fname" class="input-text" placeholder="<?php echo t('First Name'); ?>" required>
                </td>
                <td class="label-td">
                    <input type="text" name="lname" class="input-text" placeholder="<?php echo t('Last Name'); ?>" required>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="address" class="form-label"><?php echo t('Address:'); ?> </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input type="text" name="address" class="input-text" placeholder="<?php echo t('Address'); ?>" required>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="nic" class="form-label"><?php echo t('NIC:'); ?> </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input type="text" name="nic" class="input-text" placeholder="<?php echo t('NIC Number'); ?>" required>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="dob" class="form-label"><?php echo t('Date of Birth:'); ?> </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input type="date" name="dob" class="input-text" required>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                </td>
            </tr>

            <tr>
                <td>
                    <input type="reset" value="<?php echo t('Reset'); ?>" class="login-btn btn-primary-soft btn" >
                </td>
                <td>
                    <input type="submit" value="<?php echo t('Next'); ?>" class="login-btn btn-primary btn">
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
