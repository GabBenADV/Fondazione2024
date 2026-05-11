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
                <div id="page-menu-wrap" style="background-color: #eee">
                    <div class="container">
                        <div class="page-menu-row">

                            <nav class="page-menu-nav one-page-menu">
                                <ul class="page-menu-container">

                                
                                    <?php foreach($blocks as $b){ ?>
                                        <li class="page-menu-item">
                                            <a href="#" data-href="#<?= paranoia($b['title']) ?>">
                                                <div style="color:<?= $b['parameters']['color'] ?>"><?= $b['title'] ?></div>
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
            
            echo $b['print'];
        }

        /*foreach($blocks as $b){

            //$columnSize = count($b['columns'])>0 ? 12/count($b['columns']) : 12;

            ?>
            
            <?php
        }*/
    }
?>
<?php /*
<div id="page-menu">
    <div id="page-menu-wrap" style="background-color: #eeeeee; color: #67031b;">
        <div class="container">
            <div class="page-menu-row">

                <!--<div class="page-menu-title"><span>Natural Selection</span></div>-->

                <nav class="page-menu-nav one-page-menu">
                    <ul class="page-menu-container">
                       <li class="page-menu-item">
							<a href="#" data-href="#fashion">
                                <div class="verde-salvia text-uppercase">Fashion</div>
                            </a>
						</li>
                        <li class="page-menu-item">
							<a href="#" data-href="#jewels">
                                <div class="gold text-uppercase">Art Jewels &amp; Bijoux</div>
                            </a>
						</li>
                        <li class="page-menu-item">
							<a href="#" data-href="#beauty">
                                <div class="rosa text-uppercase">Beauty</div>
                            </a>
						</li>
                        <li class="page-menu-item">
							<a href="#" data-href="#art">
                                <div class="petrol text-uppercase">Art &amp; Design</div>
                            </a>
						</li>
						<li class="page-menu-item">
							<a href="#" data-href="#vt">
								<div class="bordeaux text-uppercase">Virtual Tour</div>
							</a>
						</li>
                    </ul>
                </nav>

                <div id="page-menu-trigger"><i class="icon-reorder"></i></div>

            </div>
        </div>
    </div><div class="page-menu-wrap-clone" style="height: 48px;"></div>
</div>
*/ ?>