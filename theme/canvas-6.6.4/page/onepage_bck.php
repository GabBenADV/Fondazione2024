<?php
    if(!defined('_VALID_PHP')){
        die('Direct access is not allowed.');
    }

    //Recupero i blocchi 
    $blocks = $frontend->getBlocks();

    if(is_array($blocks)){

        if($row['anchors']){

            ?>
            <div id="page-menu">
                <div id="page-menu-wrap" class="grigio_bkg_about">
                    <div class="container">
                        <div class="page-menu-row">

                            <nav class="page-menu-nav one-page-menu">
                                <ul class="page-menu-container">
                                    <?php foreach($blocks as $b){ ?>
                                        <li class="page-menu-item">
                                            <a href="#" data-href="#<?= paranoia($b['title']) ?>">
                                                <div class="blu"><?= $b['title'] ?></div>
                                            </a>
                                        </li>
                                    <?php } ?>
                                    
                                </ul>
                            </nav>

                            <div id="page-menu-trigger"><i class="icon-reorder"></i></div>

                        </div>
                    </div>
                </div>
            </div>
            <?php
            
        }

        foreach($blocks as $b){

            //$columnSize = count($b['columns'])>0 ? 12/count($b['columns']) : 12;

            ?>
            <div class="page-section blu-bkg" id="<?= paranoia($b['title']) ?>">

                <div class="row clearfix mx-0">
                    <?php foreach($b['columns'] as $c){

                        switch($c['type']){
                            case 'html':
                                    ?>
                                    <div class="col-lg-<?= $columnSize ?> vertical-middle blu-bkg p-5 <?= $c==end($b['columns']) ? 'order-lg-last' : '' ?> about-txt">

                                        <div class="emphasis-title mb-0" data-animate="fadeIn" data-delay="200">
                                            <h3 class="moti-title font-body ls1 font-weight-normal mb-0"><?= $b['title'] ?></h3>
                                            <!--<h2 class="font-body ls1 font-weight-normal text-uppercase mb-2 text-white"><?= $cData['cc_subtitle'] ?></h2>-->

                                        </div>
                                        <p class="lead whitep" data-animate="fadeIn" data-delay="300">
                                            <?= nl2br($c['content']) ?>
                                        </p>

                                    </div>
                                    <?php
                                break;

                            case 'image':
                                    ?>
                                    <div class="col-lg-<?= $columnSize ?> center p-0 vertical-middle <?= $c==end($b['columns']) ? 'order-lg-last' : '' ?>">
                                        <?php /*if($cData['cc_image-href']!=''){ ?><a class="p-0 m-0" href="<?= $cData['cc_image-href'] ?>"><?php }*/ ?>
                                            <img class="w-100" src="<?= UPLOADURL . "gallery/cnt_pages/{$c['image']}" ?>" data-animate="fadeInLeft" data-delay="100">
                                        <?php /*if($cData['cc_image-href']!=''){ ?></a><?php }*/ ?>
                                    </div>
                                    <?php
                                break;
                        }

                        ?>
                        
                        <?php
                    } ?>
                    

                    <!--<div class="col-lg-6 center p-0 vertical-middle">
                        <?php if($cData['cc_image-href']!=''){ ?><a class="p-0 m-0" href="<?= $cData['cc_image-href'] ?>"><?php } ?>
                            <img class="w-100" alt="<?= $cData['cc_image-alt'] ?>" src="<?= UPLOADURL . "managecontents/{$cData['cc_image']}" ?>" data-animate="fadeInLeft" data-delay="100">
                        <?php if($cData['cc_image-href']!=''){ ?></a><?php } ?>
                    </div>-->

                </div>

            </div>
            <?php
        }
    }
?>

