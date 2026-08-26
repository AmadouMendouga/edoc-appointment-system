<?php require __DIR__ . '/lang/i18n.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/animations.css">
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/index.css">
    <title>eDoc</title>
    <style>
        table{
            animation: transitionIn-Y-bottom 0.5s;
        }
    </style>

</head>
<body>
    <div class="full-height spotlight-hero">
        <center>
        <table border="0">
            <tr>
                <td width="70%">
                    <font class="edoc-logo">eDoc. </font>
                    <font class="edoc-logo-sub">| <?php echo t('THE ECHANNELING PROJECT'); ?></font>
                </td>
                <td width="10%">
                    <?php lang_switcher(); ?>
                </td>
                <td width="10%">
                   <a href="login.php"  class="non-style-link"><p class="nav-item"><?php echo t('LOGIN'); ?></p></a>
                </td>
                <td  width="10%">
                    <a href="signup.php" class="non-style-link"><p class="nav-item" style="padding-right: 10px;"><?php echo t('REGISTER'); ?></p></a>
                </td>
            </tr>

            <tr>
                <td  colspan="3">
                    <p class="heading-text"><?php echo t('Avoid Hassles & Delays.'); ?></p>

                </td>
            </tr>
            <tr>
                <td  colspan="3">
                    <p class="sub-text2"><?php echo t("How is health today, Sounds like not good!"); ?><br><?php echo t("Don't worry. Find your doctor online Book as you wish with eDoc."); ?> <br>
                    <?php echo t('We offer you a free doctor channeling service, Make your appointment now.'); ?></p>
                </td>
            </tr>
            <tr>

                <td colspan="3">
                    <center>
                    <a href="login.php" >
                        <input type="button" value="<?php echo t('Make Appointment'); ?>" class="login-btn btn-primary btn" style="padding-left: 25px;padding-right: 25px;padding-top: 10px;padding-bottom: 10px;">
                    </a>
                </center>
                </td>

            </tr>
            <tr>
                <td colspan="3">

                </td>
            </tr>
        </table>
        <p class="sub-text2 footer-hashen"><?php echo t('A Web Solution by Hashen.'); ?></p>
    </center>

    </div>
    <script src="js/ui-effects.js" defer></script>
</body>
</html>
