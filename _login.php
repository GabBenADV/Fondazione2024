<?php
/**
 * Login
 */

define('_VALID_PHP', true);
require_once('../includes/init.inc.php');

if ($user->is_Admin())
    redirect_to('index.php');

if (isset($_POST['submit'])){
    $result = $user->login($_POST['username'], $_POST['password']);

    //Login successful
    if ($result){  
        redirect_to('index.php');
    }
}

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">

<title><?php echo $core->site_name;?></title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="shortcut icon" href="<?= $core->site_url ?>favicon.ico" />

 <!-- Bootstrap -->
 <link rel="stylesheet" href="vendor/bootstrap-4.1.2-dist/css/bootstrap.css" />

<!-- CSS: implied media=all -->
<link rel="stylesheet" href="css/all.css" type="text/css" />
<!-- end CSS-->

<!-- the only JS in head -->

</head>
<body class="login">
    <div id="loading_overlay">
        <div class="loading_message round_bottom">
            <img alt="loader" src="images/loader.gif" />
        </div>
    </div>
    <div id="login-wrapper">
        <div id="logo_login">
            <p align="center"><img src="<?= ADMINURL ?>images/logo_login.png"/></p>
        </div>

        <div id="login-form">
            <div id="msgholder">
            <?php print $core->showMsg;?>
            </div>
            <form action="" method="post" name="login_form" class="login sepH_c">
                <label for="user"> <span><?php echo _USERNAME;?> </span> <input
                    type="text" name="username" id="user" /> </label> <label
                    for="password"> <span><?php echo _PASSWORD;?> </span> <input
                    type="password" name="password" id="password" /> </label>
                <button class="btn btn_c" type="submit" name="submit" id="loginBtn">Login</button>
            </form>
            <div class="content_btm">
                <a href="../index.php" class="small">&lsaquo; <?php echo _LG_BACK;?> </a>
            </div>
        </div>

        <div class="under-form">
            Copyright &copy;
            <?php echo date('Y').' '.$core->site_name;?>
        </div>
    </div>
    <!-- add required JS -->
    <script type="text/javascript">
        $(document).ready(function(){
            // loading box
            function loadingOverlay(){
                $("#loading_overlay .loading_message").delay(200).fadeOut(function(){});
                $("#loading_overlay").delay(500).fadeOut();
            }

            window.onload = function () {
                loadingOverlay();
            };

            // close alert box
            $('.alert-text .close').live('click', function(){
                $(this).parents('.alert-wrapper').slideUp('normal');
                $(this).parents('.alert-text').css('display','none');
                return false;
            });
        });
    </script>
</body>
</html>