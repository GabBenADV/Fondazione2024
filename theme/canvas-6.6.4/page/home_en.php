<?php
if (!defined('_VALID_PHP'))
	die('Direct access to this location is not allowed.');
?>

<div class="slider-container rev_slider_wrapper" style="height: 500px;">
    <div id="revolutionSlider" class="slider rev_slider" data-plugin-revolution-slider data-plugin-options='{"gridwidth": 800, "gridheight": 500}'>
        <ul>
            <?php
            $elementi = getValues("filepath, link_url", "slider", "active=1 ORDER BY `order`");
            foreach($elementi as $e)
            {
                ?>
                <li data-transition="fade" data-slotamount="5" data-delay="3000"

                    <?php
                    if(!empty($e['link_url']))
                    {
                        ?>
                        data-link="<?= $e['link_url'] ?>">
                        <?php
                    } else {
                    ?>
                        >
                        <?php
                    }
                    ?>
                    <img src="<?= UPLOADURL . $e['filepath'] ?>" data-bgfit="cover" data-bgposition="center top" data-bgrepeat="no-repeat">
                </li>
                <?php
            }
            ?>
        </ul>
    </div>
</div>

<div id="home-intro" class="home-intro">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1 class="short word-rotator-title" style="color:#FFF;">
                   EN ADV promuove e diffonde
                    <strong>
                        <span class="word-rotate">
                            <span class="word-rotate-items">
                                <span>cultura</span>
                                <span>saperi</span>
                                <span>abilità</span>
                            </span>
                        </span>
                    </strong>
                    per la Comunicazione d'impresa
                </h1>
            </div>
        </div>
    </div>
</div>

<div class="home-news">
	<div class="container" style="margin-top:20px;">

        <div class="col-md-6">
            <h2 style="color:#FFF">In <strong>evidenza</strong></h2>

            <div class="featured-box featured-box-secundary default">
                <div class="box-content">
                	<div class="row">
                	    <?php
                	    $sql = "SELECT n.id, n.image, n.slug, p.title, p.abstract
                                FROM news n
                                INNER JOIN news_pages p ON p.fk_news_id=n.id
                                WHERE n.featured=1 AND lang = '" . $core->site_language ."'
                                      AND p.active=1 AND (n.scadenza IS NULL OR n.scadenza > NOW()) LIMIT 1";
                	    $featured = $db->fetch_all($sql);

                	    if(!empty($featured))
                	    {
                	        $featured = $featured[0];  // E' obbligatorio avere almeno 1 news in evidenza.

                	        $img = (empty($featured['image'])) ? UPLOADURL . "news_default.jpg" : UPLOADURL . $featured['image'];
                	        ?>
                            <div class="col-md-12">
                                <h5 style="text-align: left;"><?= $featured['title'] ?></h5>
                            </div>
                            <div class="col-md-12">
                                <span class="thumbnail">
                                   <img src="<?= $img ?>" alt="<?= $featured['title'] ?>">
                                </span>
                            </div>
                            <div class="col-md-10">
                                <div style="text-align: left;"><?= cleanOut($featured['abstract']) ?></div>
                            </div>
                            <div class="col-md-2">
                                <a href="<?= SITEURL ?>news/<?= $featured['slug'] ?>.html" class="btn btn-primary pull-right">
									<i class="fa fa-chevron-right"></i>
                                </a>
                            </div>
                     </div>
                        <?php
                	    }
                	    ?>

                </div>
             </div>

        </div>

        <div class="col-md-6">
            <div class="recent-posts push-bottom">
                <h2 style="color:#FFF"><strong>News</strong></h2>
                <div class="row">
                    <div class="owl-carousel" data-plugin-options='{"items": 1, "autoHeight": true, "autoplay": true, "autoplayTimeout": 6000, "autoplayHoverPause": true}'>
                        <?php
                        $sql = "SELECT n.id, n.image, n.data, n.slug, p.title, p.abstract, DATE_FORMAT(n.data, '%b') AS 'datem'
                                FROM news n
                                INNER JOIN news_pages p ON p.fk_news_id=n.id
                                WHERE n.home_page=1 AND lang = '" . $core->site_language ."'
                                      AND p.active=1 AND (n.scadenza IS NULL OR n.scadenza > NOW())
                                ORDER BY data DESC
                                LIMIT 4";
                	    $news = $db->fetch_all($sql);

                	    for($i=0; $i < count($news); $i++)
                	    {
                	        $data_unix = strtotime($news[$i]['data']);
                	        ?>
                            <div>
                                <div class="col-md-6">
                                    <article>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="date">
                                                    <span class="day"><?= date('d', $data_unix) ?></span>
                                                    <span class="month"><?= strtoupper($news[$i]['datem']) ?></span>
                                                </div>
                                                <h4><?= $news[$i]['title'] ?></h4>
                                                <div><?= cleanOut($news[$i]['abstract']) ?></div>
                                             </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <a href="<?= SITEURL ?>news/<?= $news[$i]['slug'] ?>.html"  class="btn btn-primary pull-right">
	                                               	<i class="fa fa-chevron-right"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </article>
                                </div>
                                <?php
                                $i += 1;
                                if(isset($news[$i]))
                                {
                                    $data_unix = strtotime($news[$i]['data']);
                                    ?>
                                    <div class="col-md-6">
                                        <article>
                                            <div class="row">
                                            <div class="col-md-12">
                                                <div class="date">
                                                    <span class="day"><?= date('d', $data_unix) ?></span>
                                                    <span class="month"><?= strtoupper($news[$i]['datem']) ?></span>
                                                </div>
                                                <h4><?= $news[$i]['title'] ?></h4>
                                                <div><?= cleanOut($news[$i]['abstract']) ?></div>
                                             </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <a href="<?= SITEURL ?>news/<?= $news[$i]['slug'] ?>.html"  class="btn btn-primary pull-right">
                                                    	<i class="fa fa-chevron-right"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </article>
                                    </div>
                                    <?php
                                }
                                ?>
                            </div>
                            <?php
                	    }
                	    ?>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>



<div class="container push-top">

    <div class="row center" style="margin-bottom:20px;">
		<h1>Scegli i servizi <strong>Premium</strong></h1>
    </div>

	<div class="col-md-3 col-sm-6 col-xs-12">

        <div class="feature-box secundary">
            <div class="feature-box-icon">
                <i class="fa fa-tasks"></i>
            </div>
            <div class="feature-box-info">
            	<h3 class="shorter"><a href="/Servizi/Studi-amp-ricerche.html">Ricerche</a></h3>
            </div>
        </div>

	</div>

	<div class="col-md-3 col-sm-6 col-xs-12">

        <div class="feature-box secundary">
            <div class="feature-box-icon">
                <i class="fa fa-gears"></i>
            </div>
            <div class="feature-box-info">
                <h3 class="shorter"><a href="/Servizi/Fondo-Ascai.html">Banche dati</a></h3>
            </div>
        </div>

	</div>
	<div class="col-md-3 col-sm-6 col-xs-12">

        <div class="feature-box secundary">
            <div class="feature-box-icon">
                <i class="fa fa-info"></i>
            </div>
            <div class="feature-box-info">
                <h3 class="shorter"><a href="/Servizi/Formazione.html">Formazione</a></h3>
            </div>
        </div>

	</div>
	<div class="col-md-3 col-sm-6 col-xs-12">

        <div class="feature-box secundary">
            <div class="feature-box-icon">
                <i class="fa fa-group"></i>
            </div>
            <div class="feature-box-info">
                <h3 class="shorter"><a href="/Servizi/Partnership.html">Partnership</a></h3>
            </div>
        </div>

	</div>

</div>

<section class="section section-custom-map">
	<section class="section section-default section-footer">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="recent-posts">
                        <h2 style="color:#828282; margin-bottom:20px;">In <strong>Evidenza</strong></h2>
                        <div class="row">
                            <div class="owl-carousel" data-plugin-options='{"items": 1, "autoHeight": true, "autoplay": true, "autoplayTimeout": 4000, "autoplayHoverPause": true}'>
                                <?php
                                /**
                                 * NEWS IN EVIDENZA
                                 */
                                $sql = "SELECT n.id, n.slug, n.image, n.data, p.title, p.abstract, DATE_FORMAT(n.data, '%b') AS 'datem'
                                        FROM news n
                                        INNER JOIN news_pages p ON p.fk_news_id=n.id
                                        WHERE n.home_page=1 AND lang = '" . $core->site_language ."'
                                              AND p.active=1 AND (n.scadenza IS NULL OR n.scadenza > NOW())
                                        ORDER BY data DESC
                                        LIMIT 4";
                                $news = $db->fetch_all($sql);

                                for($i=0; $i < count($news); $i++)
                                {
                                    $data_unix = strtotime($news[$i]['data']);
                                    ?>
                                    <div>
                                        <div class="col-md-6">
                                            <article>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="date">
                                                            <span class="day"><?= date('d', $data_unix) ?></span>
                                                            <span class="month"><?= strtoupper($news[$i]['datem']) ?></span>
                                                        </div>
                                                        <h4><?= $news[$i]['title'] ?></h4>
                                                        <div class="st_hn"><?= cleanOut($news[$i]['abstract']) ?></div>
                                                     </div>
                                                </div>
                                                <div class="row" style="margin-top:10px;">
                                                    <div class="col-md-12">
                                                        <a href="<?= SITEURL ?>news/<?= $news[$i]['slug'] ?>.html"  class="btn btn-primary pull-right">
                                                        	<i class="fa fa-chevron-right"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </article>
                                        </div>
                                        <?php
                                        $i += 1;
                                        if(isset($news[$i]))
                                        {
                                            $data_unix = strtotime($news[$i]['data']);
                                            ?>
                                            <div class="col-md-6">
                                                <article>
                                                    <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="date">
                                                            <span class="day"><?= date('d', $data_unix) ?></span>
                                                            <span class="month"><?= strtoupper($news[$i]['datem']) ?></span>
                                                        </div>
                                                        <h4><?= $news[$i]['title'] ?></h4>
                                                        <div class="st_hn"><?= cleanOut($news[$i]['abstract']) ?></div>
                                                     </div>
                                                    </div>
                                                    <div class="row" style="margin-top:10px;">
                                                        <div class="col-md-12">
                                                            <a href="<?= SITEURL ?>news/<?= $news[$i]['slug'] ?>.html"  class="btn btn-primary pull-right">
                                                                <i class="fa fa-chevron-right"></i>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </article>
                                            </div>
                                            <?php
                                        }
                                        ?>
                                    </div>
                                    <?php
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <h2 style="color:#828282; margin-bottom:20px;"><strong>Guest</strong> book</h2>
                    <div class="row">
                        <div class="owl-carousel owl-theme mb-none" data-plugin-options='{"items": 1, "autoHeight": true, "autoplay": true, "autoplayTimeout": 5000, "autoplayHoverPause": true}'>
                            <?php
                            /**
                             * GUESTBOOK
                             */
                            $guestbook = getValues('filepath, nome, titolo, messaggio', 'guestbook', 'active=1 ORDER BY ordine');
                            foreach($guestbook as $g)
                            {
                                ?>
                                <div>
                                    <div class="col-md-12">
										<div class="testimonial testimonial-primary">
											<blockquote>
                                            	<p><?= $g['messaggio'] ?></p>
                                        	</blockquote>
                                            <div class="testimonial-arrow-down"></div>
                                            <div class="testimonial-author">
                                                <div class="testimonial-author-thumbnail img-thumbnail">
                                                    <img src="<?= UPLOADURL . $g['filepath'] ?>" alt="<?= $g['nome'] ?>">
                                                </div>
                                                <p><strong><?= $g['nome'] ?></strong>
                                                <span><?= $g['titolo'] ?></span></p>
                                            </div>
                                         </div>
                                    </div>
                                </div>
                                <?php
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</section>

<?php
/**
 * CARUSEL
 */
$elementi = getValues('filepath, link_url, url, etichetta', 'carusel', 'active=1 ORDER BY `order`');
if(!empty($elementi))
{
    ?>
    <div class="container">
        <div class="row center">
            <div class="owl-carousel owl-theme" data-plugin-options='{"items": 6, "singleItem": false, "autoplay": true, "autoplayTimeout": 3000}'>
                    <?php
                    foreach($elementi as $e)
                    {
                        ?>
                        <div>
                            <?php
                            if(!empty($e['url']))
                            {
                                ?>
                                <a href="<?= $e['url'] ?>">
                                <?php
                            }
                            ?>
                            <img class="img-responsive" src="<?= UPLOADURL . $e['filepath'] ?>" alt="<?= empty($e['etichetta']) ? $e['etichetta'] : "logo" ?>">
                            <?php
                            if(!empty($e['url']))
                            {
                                ?>
                                </a>
                                <?php
                            }
                            ?>
                        </div>
                        <?php
                    }
                    ?>
                </div>
             </div>
        </div>
    </div>
    <?php
}
?>

<footer id="footer">
    <div class="container">
        <div class="row">
            <div class="footer-ribbon">
                <span>Get in Touch</span>
            </div>
            <div class="col-md-5 push-top" style="margin-top:60px;">
                <div class="newsletter">
                    <h4>Newsletter</h4>
                    <p>Iscriviti alla newsletter per essere informato sul mondo ASCAI</p>
                        <a class="btn btn-default" href="?page=subscribe">Iscriviti ora!</a>
	                </div>
            </div>


            <div class="col-md-5 push-top" style="margin-top:60px;">
                <div class="contact-details">
                    <h4>Contatti</h4>
                    <ul class="contact">
                        <li><p><i class="fa fa-map-marker"></i> <strong>Indirizzo:</strong> Via Ettore Ara 6 - 13100 Vercelli</p></li>
                        <li><p><i class="fa fa-envelope"></i> <strong>Email:</strong> <a href="mailto:<?= $core->site_email ?>"><?= $core->site_email ?></a></p></li>
                    </ul>
                </div>
            </div>
            <div class="col-md-2 push-top" style="margin-top:60px;">
                <h4>Seguici</h4>
                <div class="social-icons">
                                    <ul class="header-social-icons social-icons hidden-xs">
                                        <li class="social-icons-facebook"><a href="http://www.facebook.com/" target="_blank" title="Facebook"><i class="fa fa-facebook"></i></a></li>
                                        <li class="social-icons-twitter"><a href="http://www.twitter.com/" target="_blank" title="Twitter"><i class="fa fa-twitter"></i></a></li>
                                        <li class="social-icons-linkedin"><a href="http://www.linkedin.com/" target="_blank" title="Linkedin"><i class="fa fa-linkedin"></i></a></li>
                                    </ul>
                </div>
            </div>
        </div>
    </div>
