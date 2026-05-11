<?php class boutique{ 
    
    
    
    public function printFrontend($parameters){

        ob_start();

        ?>
        <div class="page-section" id="<?= $parameters['blocktitleid'] ?>" style="<?= isset($parameters['background']) ? "background: url('{$parameters['background']}'); background-size: cover; background-position: center center; background-repeat: no-repeat" : "background-color:{$parameters['color']};" ?>">
            <div class="row clearfix mx-0">
        
                <div class="col-lg-6 col-sm-7 center p-0">
                    <?php 
                        switch($parameters['cover-options']){
                            case 'opt-cover':
                                ?>
                                <a href="<?= !is_null($parameters['link']) && !empty($parameters['link']) ? $parameters['link'] : '#' ?>">
                                    <img src="<?= $parameters['cover'] ?>" alt="" data-animate="fadeInLeft" data-delay="100" style="width: 100%; height: 100%">
                                </a>
                                <?php
                                break;
                            case 'opt-virtualtour':
                                ?>
                                <iframe src="<?= $parameters['virtualtour'] ?>" style="width: 100%; height: 600px" data-delay="100"></iframe>
                                <?php
                        } 
                    ?>
                    
                </div>
        
                <div class="col-lg-4 col-sm-5">
                    <div class="emphasis-title mb-0" data-animate="fadeIn" data-delay="200">
                        <h2 style="font-size: 42px;" class="font-body ls1 font-weight-normal text-uppercase mb-2"><?= $parameters['blocktitle'] ?></h2>
                    </div>
                    <p style="color: #FFFFFF;" class="lead" data-animate="fadeIn" data-delay="300"><?= $parameters['body'] ?></p>
                </div>
                
                <div class="col-lg-2 p-0 d-block d-sm-none d-lg-block">
                    <div class="vertical-middle">
                        <?php if(isset($parameters['image1'])){ ?>
                            <img src="<?= $parameters['image1'] ?>" class="img-responsive mb-3" alt="" data-animate="fadeIn" data-delay="400">
                        <?php } ?>
                        <?php if(isset($parameters['image1'])){ ?>
                            <img src="<?= $parameters['image2'] ?>" class="img-responsive mb-3" alt="" data-animate="fadeIn" data-delay="500">
                        <?php } ?>
                        <?php if(isset($parameters['image1'])){ ?>
                            <img src="<?= $parameters['image3'] ?>" class="img-responsive mb-3 " alt="" data-animate="fadeIn" data-delay="600">
                        <?php } ?>
                    </div>
                </div>
        
            </div>
            <div class="row d-none d-sm-flex d-lg-none mt-3">
                <?php if(isset($parameters['image1'])){ ?>
                <div class="col-4"> 
                    <img src="<?= $parameters['image1'] ?>" class="img-responsive mb-3" alt="">
                </div>
                <?php } ?>
                <?php if(isset($parameters['image1'])){ ?>
                <div class="col-4">
                    <img src="<?= $parameters['image2'] ?>" class="img-responsive mb-3" alt="">
                </div>
                <?php } ?>
                <?php if(isset($parameters['image1'])){ ?>
                <div class="col-4">
                    <img src="<?= $parameters['image3'] ?>" class="img-responsive mb-3" alt="">
                </div>
                <?php } ?>
            </div>
            <div class="pb-5 d-block d-sm-none"></div>
            
        </div>
        <?php 

        $body = ob_get_contents();
        ob_end_clean();
        return $body;

        }

    }

?>