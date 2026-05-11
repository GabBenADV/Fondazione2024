<?php
if (!defined('_VALID_PHP'))
    die('Direct access to this location is not allowed.');
?>
<!DOCTYPE html>
<html lang="it">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title><?= $core->site_name ?> | AdminCP</title>

        <link rel="shortcut icon" href="<?= $core->site_url ?>favicon.ico" />

        <!-- CSS -->
        <link rel="stylesheet" href="css/all.css" type="text/css" />
        <link rel="stylesheet" href="js/jquery-ui/css/themes/base/jquery-ui.css">

        <!-- Bootstrap -->
        <link rel="stylesheet" href="vendor/bootstrap-4.1.2-dist/css/bootstrap.css" />

        <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/malihu-custom-scrollbar-plugin/3.1.5/jquery.mCustomScrollbar.min.css"> -->

        <link rel="stylesheet" href="css/custom.css" type="text/css" />
        <!-- #END CSS-->

        <script type="text/javascript">
            var IMGURL = "<?= ADMINURL ?>images";
            var ADMINURL = "<?= ADMINURL ?>";
        </script>

        <!-- TOP JS -->
        <script type="text/javascript" src="plugin/tinymce/tinymce.min.js"></script>

        <script type="text/javascript" src="js/jQuery 3.3.1/jquery.js"></script>
        <script type="text/javascript" src="js/jquery-ui/jquery-ui.min.js"></script>
        <script type="text/javascript" src="js/jquery.form.min.js"></script>

        <script type="text/javascript" src="js/vue/vue.js"></script>

        <script type="text/javascript" src="vendor/popper/tooltip.js"></script>
        <script type="text/javascript" src="vendor/popper/popper.js"></script>
        <script type="text/javascript" src="vendor/bootstrap-4.1.2-dist/js/bootstrap.js"></script>
        <script type="text/javascript" src="vendor/sidebar/sidebar.js"></script>
        <!-- #END TOP JS -->
    </head>

    <body>
        <!-- TOP NAVBAR -->
        <nav class="navbar navbar-dark bg-dark py-1 w-auto" id="navbar">
            <button id="sidebarCollapse" class="btn btn-outline-secondary navbar-toggler mr-auto" type="button">
                <i class="fas fa-bars"></i>
            </button>
            <img class="navbar-logo" src="<?= ADMINURL ?>images/logo_header.png" style="background: none !important; filter: invert(100%) sepia(100%) saturate(0%) hue-rotate(180deg) brightness(103%) contrast(103%);" alt="AdminCP" />
            
            <div class="btn-group dropleft" id="profile-menu">
                <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown"><?= getLabel('_PROFILE') ?></button>
                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                    <a class="dropdown-item" href="<?= ADMINURL ?>index.php?do=profile"><?= getLabel('_ACCOUNT') ?></a>
                    <a class="dropdown-item" href="<?= SITEURL ?>" target="_blank"><?= getLabel('_WEBSITE') ?></a>
                    <a class="dropdown-item" href="<?= ADMINURL ?>logout.php"><?= getLabel('_LOGOUT') ?></a>
                </div>
            </div>
        </nav>
        <!-- #END TOP NAVBAR -->

        <!-- MAIN WRAPPER -->
        <div class="wrapper">
            <!-- SIDEBAR -->
            <nav id="sidebar">
                <!-- <div class="sidebar-header">
                    <a href="index.php"><img src="<?= ADMINURL ?>images/logo_header.png" alt="adminCP" /></a>
                </div> -->
                <ul class="list-unstyled components">
                    <?php 
                    $return = $user->getUserAccessList();
                    $menus = $return['key'];
                    $image = $return['image'];
                    $use = $return['use'];
                    $const = $return['const'];
                    ?>
                    <li <?= empty($use) ? 'class="active"' : '' ?>>
                        <a href="index.php">
                            <i class="fa fa-home"></i> <?= getLabel('_DASHBOARD') ?>
                        </a>
                    </li>
                    <?php
                    foreach ($menus as $key => $m) { ?>
                        <li class="menu">
                            <a href="#menu_<?= $key ?>" data-toggle="collapse" aria-expanded="<?= isset($use[$key]) ? 'true' : 'false' ?>" class="dropdown-toggle">
                                <i class="fa fa-<?= $image[$key] ?>"></i> <?= getLabel($const[$key]) ?>
                            </a>
                            <ul class="collapse list-unstyled <?= isset($use[$key]) ? 'show' : '' ?>" id="menu_<?= $key ?>">
                                <?php 
                                foreach ($m as $skey => $s) {
                                ?>
                                    <li <?= isset($use[$skey]) ? 'class="active"' : '' ?>>
                                        <a href="index.php?do=<?= $skey ?>"><?= getLabel($s) ?></a>
                                    </li>
                                <?php 
                                }
                                ?>
                            </ul>
                        </li>
                    <?php 
                    }
                    ?>
                </ul>
                <div class="sidebar-footer">
                    <?= getLabel('_COPYRIGHT') ?> &copy; <?php echo date('Y') . ' ' . $core->site_name; ?><br>
                    <a href="mailto:<?= $core->site_email ?>"><?php echo $core->site_email; ?></a><br>
                    Powered by <a href="https://www.adverteaser.com/" target="_blank" rel="noopener">AdminCP</a> (v. <?php echo $core->version; ?>)
                </div>
            </nav>
            <!-- #END SIDEBAR -->

            <!-- CONTENT -->
            <div id="content">
                <!-- PROGRESS BAR -->
                <div id="loading_progress">
                    <div class="progress progress-form">
                        <div class="progress-bar progress-bar-striped bg-success progress-bar-animated" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
                <!-- #END PROGRESS BAR -->
                <!-- LOADING BAR -->
                <div id="loading_overlay">
                    <div class="loading_message round_bottom">
                        <img alt="loader" src="images/loader.gif" />
                    </div>
                </div>
                <!-- #END LOADING BAR -->

                <?php
                // ricrea la view principale
                require_once(ADMINVIEWSPATH . 'admincp/admincp.view.php');
                ?>

            </div>
            <!-- #END CONTENT -->
        </div>
        <!-- #END MAIN WRAPPER -->
        
        <!-- BOTTOM JS -->
        <!-- FontAwesome Icons -->
        <link rel="stylesheet" href="vendor/fontawesome-free-5.2.0-web/css/all.css" />                          
        <script type="text/javascript" src="js/uitotop/js/jquery.ui.totop.js"></script>
        <script type="text/javascript">
            function loadingOverlay() {
                $("#loading_overlay .loading_message").delay(200).fadeOut(function() {});
                $("#loading_overlay").delay(500).fadeOut();
            }

            window.onload = function() {
                loadingOverlay();
            };

            $(document).ready(function() {
                /* $("#sidebar").mCustomScrollbar({
                    theme: "dark"
                }); */

                $('#sidebarCollapse').on('click', function() {
                    // open or close navbar
                    $('#sidebar').toggleClass('active');
                    // close dropdowns
                    $('.collapse.in').toggleClass('in');
                    // and also adjust aria-expanded attributes we use for the open/closed arrows
                    // in our CSS
                    $('a[aria-expanded=true]').attr('aria-expanded', 'false');
                });

                $('.menu > .dropdown-toggle').on('click', function() {
                    $("a[aria-expanded='true']").next().not($(this).next()).removeClass('collapse').removeClass('show').addClass('collapsing').delay(350).removeClass('collapsing').addClass('collapse');
                    $("a[aria-expanded='true']").not($(this).next()).addClass('collapsed').attr('aria-expanded', 'false');
                });

                // close alert box
                $('.alert-text .close').on('click', function() {
                    $(this).parents('.alert-wrapper').slideUp('normal');
                    $(this).parents('.alert-text').css('display', 'none');
                    return false;
                });

                // external links
                $("a[rel='external']").addClass("external").on('click', function() {
                    window.open($(this).attr('href'));
                    return false;
                });

                // lang switcher
                $('a.langchange').on('click', function() {
                    $.cookie("LANG_ADMINCP", $(this).attr('rel'), {
                        expires: 120,
                        path: '/'
                    });

                    var target = $(this).attr('href');
                    window.location.href = target;
                    return false
                });

                // slide to top link
                $().UItoTop({
                    easingType: 'easeOutQuart'
                });

                $('[data-toggle="tooltip"]').tooltip();
            });

            function scrollToTop() {
                $("html, body").animate({
                    scrollTop: 0
                }, 800);
            }

            function showLoader() {
                $("#loading_overlay .loading_message").fadeIn(function() {});
                $("#loading_overlay").fadeIn();
            }

            function hideLoader() {
                $("#loading_overlay .loading_message").fadeOut(function() {});
                $("#loading_overlay").fadeOut();
            }

            function showProgressbar() {
                $("#loading_progress .progress_bar").fadeIn(function() {});
                $("#loading_progress").fadeIn();
            }

            function hideProgressbar() {
                $("#loading_progress .progress_bar").hide();
                $("#loading_progress").hide();
                setTimeout(function() {
                    $('.progress-bar').prop("aria-valuenow", 0);
                    $('.progress-bar').css("width", '0%');
                }, 300);
            }

            function checkLogged(msg) {
                if (msg == 'NO_LOGGED') {
                    window.location.href = '<?php echo $core->site_url . '/admincp'; ?>';
                    return false;
                } 
                else {
                    return true;
                }
            }
        </script>
        <!-- END BOTTOM JS -->
    </body>
</html>
