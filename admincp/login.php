<?php
/**
 * Login
 */

define('_VALID_PHP', true);
require_once('../includes/init.inc.php');

require_once(LIB.'admincp.class.php');
$admincp = new AdminCP();
if ($user->is_Admin())
    redirect_to('index.php');

if (isset($_POST['submit'])) {
    $result = $user->login($_POST['username'], $_POST['password']);
    
    //Login successful
    if ($result === true){  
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
<script type="text/javascript" src="js/jQuery-1.12.3/jquery-1.12.3.min.js"></script>
<script type="text/javascript" src="js/jquery-ui/jquery-ui.min.js"></script>

</head>
<body>

    <?php 
        $imagesDir = ADMINPATH . 'images/login/';
        $images = glob($imagesDir . '*.{jpg,jpeg,png,gif}', GLOB_BRACE);
        $randomImage = array_pop(explode('/', $images[array_rand($images)]));
    ?>
    <div id="container" style="background: url('<?= ADMINURL ?>images/login/<?= $randomImage ?>') no-repeat center top;" class="bkg_login" >
        <div class="row justify-content-center align-items-center" style="height:100vh">
            <div class="card" style="background-color: rgba(255,255,255,0.91);">
                <div class="card-heading">
                    <p align="center"><img src="<?= ADMINURL ?>images/logo_login.png"/></p>
                </div>
                <?php if(isset($result)){?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert"><i class="fa fa-exclamation"></i><?= $result ?></div>
                <?php unset($result); } ?>
                <div class="card-body">
                    <form action="" method="post" name="login_form" class="login sepH_c">
                        <div class="form-group">
                            <label for="user"> <span><?= getLabel('_USERNAME') ?></label>
                            <input class="form-control" type="text" name="username" id="user" />
                        </div>
                        <div class="form-group">
                            <label for="password"> <span><?= getLabel('_PASSWORD')?></label> 
                            <input class="form-control" type="password" name="password" id="password" />
                        </div>
                        <button class="btn btn-outline-primary" type="submit" name="submit" id="loginBtn"><?= getLabel('_LOGIN')?></button>
                    </form>
                </div>
                <div class="card-footer">
                    <a href="../index.php" class="small">&lsaquo; <?= getLabel('_WEBSITE')?> </a>
                    <br/>
                    <small>
						<?= getLabel('_COPYRIGHT')?> <sup>&copy;</sup>
                        <?php echo date('Y').' '.$core->site_name;?>
                    </small>
                </div>
            </div>        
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

        });
    </script>
</body>
</html>