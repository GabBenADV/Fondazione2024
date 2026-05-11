<?php



if (!defined('_VALID_PHP'))
	die('Direct access to this location is not allowed.');

if (!isset($_GET['lang'])) {
	redirect_to($langs->frontend_url);
}

?>
<!DOCTYPE html>
<html dir="ltr" lang="<?= $langs->frontend_lang ?>">

<head>

	<!-- Google tag (gtag.js) -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=G-VCMQ8TDEQH"></script>
	<script>
	  window.dataLayer = window.dataLayer || [];
	  function gtag(){dataLayer.push(arguments);}
	  gtag('js', new Date());

	  gtag('config', 'G-VCMQ8TDEQH');
	</script>

	<!-- Meta -->
	<meta charset="utf-8">
	<meta name="generator" content="Powered by Adverteaser adminCP v<?= $core->version ?>">
	<title><?= $frontend->title ?> | <?= $core->site_name ?></title>
	<meta name="description" content="<?= !empty($frontend->description) ? $frontend->description : "" ?>" />
	<meta name="keywords" content="<?= !empty($frontend->keywords) ? $frontend->keywords : "" ?>" />

	<meta property="og:title" content="<?= $frontend->title ?>" />
	<meta property="og:type" content="website" />
	<meta property="og:url" content="<?= $core->site_url . substr($_SERVER['REQUEST_URI'], 1) ?>" />
	<?php if (!empty($frontend->featured_image)) { ?>
		<meta property="og:image" content="<?= $frontend->featured_image ?>" />
		<meta name="twitter:image-src" content="<?= $frontend->featured_image ?>">
	<?php } ?>
	<meta property="og:description" content="<?= !empty($frontend->description) ? $frontend->description : "" ?>" />

	<meta name="twitter:card" content="summary_large_image">
	<meta name="twitter:site" content="<?= $core->site_url . substr($_SERVER['REQUEST_URI'], 1) ?>">
	<meta name="twitter:title" content="<?= $frontend->title ?>">
	<meta name="twitter:description" content="<?= !empty($frontend->description) ? $frontend->description : "" ?>">
	<meta name="twitter:creator" content="<?= $core->company ?>">
	<meta name="twitter:domain" content="<?= $core->site_url . substr($_SERVER['REQUEST_URI'], 1) ?>">
	<meta name="theme-color" content="#1D71B8" />

	<?php if (in_array("ghostpage", $frontend->settings)) { ?>
		<meta name="robots" content="noindex">
	<?php } ?>

	<?php $url = "https://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]"; ?>
	<link rel='canonical' href="<?= explode("?", $url)[0] ?>">

	<?php if (isset($_GET['pg'])) {
		$next_pg = intval($_GET['pg']) + 1;
		$before_pg = intval($_GET['pg']) - 1;
		$baseUrl = explode("?", $url)[0];
	?>
		<link rel='prev' href='<?= $before_pg === 0 ? $baseUrl : "{$baseUrl}?pg={$before_pg}&ipp={$_GET['ipp']}"  ?>'>
		<link rel='next' href='<?= "{$baseUrl}?pg={$next_pg}&ipp={$_GET['ipp']}" ?>'>
	<?php } ?>

	<link rel="manifest" href="<?= SITEURL ?>manifest.json">

	<!-- Favicon -->
	<link rel="shortcut icon" href="<?= SITEURL ?>favicon.ico" type="image/x-icon" />
	<link rel="apple-touch-icon" href="<?= SITEURL ?>apple-touch-icon.png">
	
	<!-- Stylesheets
	============================================= -->

	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Ovo&display=swap" rel="stylesheet">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css?family=Lato:300,400,400italic,600,700|Raleway:300,400,500,600,700|Crete+Round:400italic" rel="stylesheet" type="text/css" />
	<link rel="stylesheet" href="<?= THEMEURL ?>css/bootstrap.css" type="text/css" />
	<link rel="stylesheet" href="<?= THEMEURL ?>style<?= $debug->minified ?>.css" type="text/css" />
	<link rel="stylesheet" href="<?= THEMEURL ?>css/swiper.css" type="text/css" />
	<link rel="stylesheet" href="<?= THEMEURL ?>css/dark.css" type="text/css" />
	<link rel="stylesheet" href="<?= THEMEURL ?>css/font-icons.css" type="text/css" />
	<link rel="stylesheet" href="<?= THEMEURL ?>css/animate.css" type="text/css" />
	<link rel="stylesheet" href="<?= THEMEURL ?>css/magnific-popup.css" type="text/css" />
	<link rel="stylesheet" href="<?= THEMEURL ?>css/colors.php?color=b60d45" type="text/css" />
    <link rel="stylesheet" href="<?=THEMEURL?>css/calendar.css" type="text/css" />    

	<!-- Custom -->
	<link rel="stylesheet" href="<?= THEMEURL ?>css/custom.css" type="text/css" />

	<meta name="viewport" content="width=device-width, initial-scale=1" />

	<!-- THEME URL FOR JS !-->
	<script>
		var themeurl = "<?= str_replace(SITEURL, '', THEMEURL) ?>";
		window.scwDisableJsAJAX = true;
		window.scwJsPath = '<?= THEMEURL ?>js';
	</script>

	<!-- External JavaScripts
	============================================= -->
	<script src="<?= THEMEURL ?>js/jquery.js"></script>
	<script src="<?= THEMEURL ?>js/plugins<?= $debug->minified ?>.js"></script>
	<script src="<?= SITEURL ?>assets/vue/vue3<?= $debug->minified ?>.js"></script>
	<script src="<?= SITEURL ?>assets/lodash/lodash<?= $debug->minified ?>.js"></script>

	<!-- SLIDER REVOLUTION CSS SETTINGS -->
	<link rel="stylesheet" type="text/css" href="<?= THEMEURL ?>include/rs-plugin/css/settings.css" media="screen" />
	<link rel="stylesheet" type="text/css" href="<?= THEMEURL ?>include/rs-plugin/css/layers.css">
	<link rel="stylesheet" type="text/css" href="<?= THEMEURL ?>include/rs-plugin/css/navigation.css">

	<script src="<?= SITEURL ?>pwa/main.js"></script>

	<!-- Iubenda w/ Google Consent Mode V2 -->
    <script type="text/javascript">
        var _iub = _iub || [];
        _iub.csConfiguration = {"ccpaAcknowledgeOnDisplay":true,"consentOnContinuedBrowsing":false,"countryDetection":true,"enableCcpa":true,"enableLgpd":true,"floatingPreferencesButtonDisplay":"bottom-left","invalidateConsentWithoutLog":true,"lgpdAppliesGlobally":false,"perPurposeConsent":true,"siteId":2856228,"cookiePolicyId":92267900,"lang":"it","cookiePolicyUrl":"https://www.comoliferrari.it/download/downloader.php?id=75","privacyPolicyUrl":"https://www.comoliferrari.it/download/downloader.php?id=74","banner":{"acceptButtonCaptionColor":"#FFFFFF","acceptButtonColor":"#6592CD","acceptButtonDisplay":true,"backgroundColor":"#FFFFFF","brandBackgroundColor":"#FFFFFF","brandTextColor":"#000000","closeButtonDisplay":false,"customizeButtonCaptionColor":"#4D4D4D","customizeButtonColor":"#DADADA","customizeButtonDisplay":true,"explicitWithdrawal":true,"listPurposes":true,"position":"float-top-center","rejectButtonCaptionColor":"#FFFFFF","rejectButtonColor":"#DADADA","rejectButtonDisplay":true,"textColor":"#000000"}};
    </script>
    <script type="text/javascript" src="//cs.iubenda.com/sync/2856228.js"></script>
    <script type="text/javascript" src="//cdn.iubenda.com/cs/ccpa/stub.js"></script>
    <script type="text/javascript" src="//cdn.iubenda.com/cs/iubenda_cs.js" charset="UTF-8" async></script>

	<!-- Google Analytics -->
	<?php if (!empty($core->analytics)) {
		echo html_entity_decode($core->analytics, ENT_QUOTES, 'UTF-8');
	} ?>
</head>

<body class="stretched">
	<?php if ($core->prevent_select) { ?>
		<style>
			body,
			img {
				-webkit-user-select: none;
				-moz-user-select: -moz-none;
				-ms-user-select: none;
				user-select: none;
			}
		</style>
	<?php } ?>
	<!-- Country Selector modal-->
	<div class="modal fade" id="country-modal" aria-hidden="true" tabindex="-1" role="dialog" aria-labelledby="country-modal">
		<div class="modal-dialog modal-lg">
			<div class="modal-body">
				<div class="modal-content">
					<div class="modal-header d-block">
						<button type="button" class="close me-1" data-dismiss="modal" aria-hidden="true">&times;</button>
						<h4 class="pl-2 modal-title "><i class="icon-world"></i> <?= getLabel('_COUNTRY_SELECT_TITLE') ?></h4>
						<br>
						<span class='pl-3'><?= str_replace('SITE', $core->site_name, getLabel('_COUNTRY_SELECT_SUB')) ?></span>
					</div>
					<div class="modal-body">
						<?php $countriesList = $langs->getCountriesList(); ?>
						<ul class="nav nav-tabs" role='tablist'>
							<?php if (is_array($countriesList)) {
								foreach ($countriesList as $continent => $countries) {
									if (!empty($countries)) {
										$country = getIndexedArray($countries, null, 'flag'); ?>
										<li class='nav-item'><a class='nav-link <?= (!empty($langs->frontend_country) ? (in_array_r($langs->frontend_country, $country) ? 'active show' : '') : '') ?>' data-toggle='tab' href="#tab-<?= paranoia($continent) ?>"><?= $continent ?></a></li>
							<?php }
								}
							} ?>
						</ul>
						<div class="tab-content">
							<?php if (is_array($countriesList)) {
								foreach ($countriesList as $continent => $countries) {
									$counter = intval(count($countries) / 3);
									$country = getIndexedArray($countries, null, 'flag'); ?>
									<div class="tab-pane container <?= (!empty($langs->frontend_country) ? (in_array_r($langs->frontend_country, $country) ? 'active show' : 'fade') : 'fade') ?>" id='tab-<?= paranoia($continent) ?>'>
										<br>
										<?php if (is_array($countries)) { ?>
											<div class='row'>
												<?php for ($j = 0; $j < 3; $j++) { ?>
													<div class="col-md-4">
														<?php for ($k = $counter * $j; $k < $counter * ($j + 1); $k++) {
															if (!empty($countries[$k])) {
														?>
																<i class="icon-angle-right"></i> <a class="countrychange" data-country="<?= $countries[$k]['flag'] ?>" data-lang="<?= $countries[$k]['languages'] ?>" href="<?= $core->site_url ?>"><?= $countries[$k]['country'] ?> (<?= strtoupper($countries[$k]['languages']) ?>)</a><br>
														<?php }
														} ?>
													</div>
												<?php } ?>
											</div>
										<?php } ?>
									</div>
							<?php }
							} ?>
						</div>
					</div>
					<div class="modal-footer">
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- Document Wrapper
    ============================================= -->
	<div id="wrapper" class="clearfix">

		<div id="wrapper-img" class="parallax-container">

			<!-- Header
			============================================= -->
			<header id="header" class="transparent-header floating-header">
				<div id="header-wrap">
					<div class="container py-2">
						<div class="header-row d-flex justify-content-between">
							<div class="col-10 col-lg-12 col-xl-2 col-xxl-3">

								<!-- Logo
								============================================= -->
								<div id="logo" class="m-auto py-2 py-lg-0 mt-lg-4 mt-xl-auto">
									<a href="https://www.fondazionecomoliferrari.it/" class="standard-logo" data-dark-logo="images/logo-dark.png"><img src="https://www.fondazionecomoliferrari.it/theme/canvas-6.6.4/images/logo/logo_FOND_bianco.png" alt="Logo"></a>
									<a href="https://www.fondazionecomoliferrari.it/" class="retina-logo" data-dark-logo="images/logo-dark@2x.png"><img src="https://www.fondazionecomoliferrari.it/theme/canvas-6.6.4/images/logo/logo_FOND_bianco.png" alt="Logo"></a>
								</div><!-- #logo end -->

							</div>
							<!-- <div class="col-1 order-lg-last">
								<div class="header-misc d-flex justify-content-end"> -->

									<!-- Top Search
									============================================= -->
									<!-- <div id="top-search" class="header-misc-icon">
										<a href="#" id="top-search-trigger"><i class="icon-line-search"></i><i class="icon-line-cross"></i></a>
									</div> --><!-- #top-search end -->

								<!-- </div>
							</div> -->
							<div class="col-1 d-lg-none">

								<div id="primary-menu-trigger">
									<svg class="svg-trigger" viewBox="0 0 100 100"><path d="m 30,33 h 40 c 3.722839,0 7.5,3.126468 7.5,8.578427 0,5.451959 -2.727029,8.421573 -7.5,8.421573 h -20"></path><path d="m 30,50 h 40"></path><path d="m 70,67 h -40 c 0,0 -7.5,-0.802118 -7.5,-8.365747 0,-7.563629 7.5,-8.634253 7.5,-8.634253 h 20"></path></svg>
								</div>

							</div>

							<!-- Primary Navigation
							============================================= -->
							<div class="col-12 col-lg-11 col-xl-9 col-xxl-8">
								<nav class="primary-menu">
	
									<ul class="menu-container justify-content-end">
										<li class="menu-item mega-menu">
											<a class="menu-link raleway fw-bold" href="#struttura"><div>LA STRUTTURA</div></a>
										</li>
										<li class="menu-item">
											<a class="menu-link raleway fw-bold" href="#futuro"><div>IL FUTURO</div></a>
										</li>
										<li class="menu-item mega-menu">
											<a class="menu-link raleway fw-bold" href="#territorio"><div>IL TERRITORIO</div></a>
										</li>
										<li class="menu-item mega-menu">
											<a class="menu-link raleway fw-bold" href="#individuo"><div>L'INDIVIDUO</div></a>
										</li>
										<li class="menu-item">
											<a class="menu-link raleway fw-bold" href="#about-us"><div>ABOUT US</div></a>
										</li>
										<li class="menu-item mega-menu">
											<a class="menu-link raleway fw-bold" href="#progetti"><div>I PROGETTI</div></a>
										</li>
										<!-- <li class="menu-item">
											<a class="menu-link raleway fw-bold" href="#storia"><div>UNA STORIA</div></a>
										</li> -->
									</ul>
	
								</nav><!-- #primary-menu end -->
							</div>

							<form class="top-search-form" action="search.html" method="get">
								<input type="text" name="q" class="form-control" value="" placeholder="Search.." autocomplete="off">
							</form>

						</div>

					</div>

				</div>
				<div class="header-wrap-clone"></div>
			</header><!-- #header end -->

			<!-- jumbo mobile -->
			<div class="container px-5 py-0 my-5 mt-xl-2 content d-md-none">
				<div id="wrapper-jumbo">
					<img src="https://www.fondazionecomoliferrari.it/theme/canvas-6.6.4/images/new/jumbo_mobile.png" alt="fondazione comoli ferrari">
				</div>
			</div>

			<!-- jumbo tablet -->
			<div class="container p-0 mt-5 mt-xl-2 mb-md-5 content d-none d-md-block d-lg-none">
				<div id="wrapper-jumbo">
					<img src="https://www.fondazionecomoliferrari.it/theme/canvas-6.6.4/images/new/jumbo-tablet.png" alt="fondazione comoli ferrari">
				</div>
			</div>
			
			<!-- jumbo desktop -->
			<div class="container p-0 mt-5 mt-lg-2 mb-lg-5 content d-none d-lg-block">
				<div id="wrapper-jumbo">
					<img src="https://www.fondazionecomoliferrari.it/theme/canvas-6.6.4/images/new/jumbo3.png" alt="fondazione comoli ferrari">
				</div>
			</div>

			<div id="struttura"></div>

		</div>

		<!-- Content
		============================================= -->
		<?php $frontend->displayPage(); ?>

		<!-- Footer
		============================================= -->
		<footer id="footer" class="dark">

			<!-- Copyrights
			============================================= -->
			<div id="copyrights">

				<div class="container clearfix">


					<div class="row d-flex align-items-center">
						<div class="col-6">
							<div>
								<a href="<?= $langs->frontend_url ?>">
									<?php /* <strong><?= $core->company ?></strong> */ ?>
									<img src="https://www.fondazionecomoliferrari.it/theme/canvas-6.6.4/images/logo/logo_FOND_ft.png" alt="logo fondazione" class="mb-4">
								</a>
							</div>
						</div>
						<div class="col-md-6 d-flex justify-content-end">
							<div>
								<b>FONDAZIONE COMOLI FERRARI</b><br>
	
								Via Enrico Mattei, n.4 – 28100 Novara (NO)<br>
	
								C.F. 94089470036<br>
	
								Iscrizione al Registro delle Persone Giuridiche n.264 del 30/01/23
							</div>
						</div>

						<!-- <div class="col-md-6 d-flex align-items-end justify-content-md-end">
							<div class="copyrights-menu copyright-links text-md-end clearfix">
							<?php if (!empty($core->iubenda[$langs->frontend_lang])) { ?>
									<a href="https://www.iubenda.com/privacy-policy/<?= $core->iubenda[$langs->frontend_lang] ?>" class="iubenda-nostyle no-brand iubenda-noiframe iubenda-embed iubenda-noiframe" title="Privacy Policy "><?= getLabel('_SITE_PRIVACY') ?></a>&nbsp;|
									<a href="https://www.iubenda.com/privacy-policy/<?= $core->iubenda[$langs->frontend_lang] ?>/cookie-policy" class="iubenda-nostyle no-brand iubenda-noiframe iubenda-embed iubenda-noiframe" title="Cookie Policy "><?= getLabel('_COOKIE_POLICY') ?></a>
									<script type="text/javascript">
										(function(w, d) {
											var loader = function() {
												var s = d.createElement("script"),
													tag = d.getElementsByTagName("script")[0];
												s.src = "https://cdn.iubenda.com/iubenda.js";
												tag.parentNode.insertBefore(s, tag);
											};
											if (w.addEventListener) {
												w.addEventListener("load", loader, false);
											} else if (w.attachEvent) {
												w.attachEvent("onload", loader);
											} else {
												w.onload = loader;
											}
										})(window, document);
									</script>
								<?php } else { ?>
									<a href="<?= getPageUrl(3) ?>"><?= getLabel('_SITE_PRIVACY') ?></a>
								<?php } ?>
								<br>

								Powered by<a href="http://www.adverteaser.com" target="_blank">Adverteaser</a>
							</div>
						</div> -->
					</div>
				</div>

			</div><!-- #copyrights end -->

		</footer><!-- #footer end -->

	</div><!-- #wrapper end -->

	<!-- Go To Top
	============================================= -->
	<div id="gotoTop" class="icon-angle-up"></div>

	<!-- Footer Scripts
	============================================= -->

	<script src="<?= THEMEURL ?>js/jquery.calendario.js"></script>
	<script src="<?= THEMEURL ?>js/events-data.js"></script>
    
	<script src="<?= THEMEURL ?>js/functions.js"></script>

	<!-- SLIDER REVOLUTION 5.x SCRIPTS  -->
	<script src="<?= THEMEURL ?>include/rs-plugin/js/jquery.themepunch.tools.min.js"></script>
	<script src="<?= THEMEURL ?>include/rs-plugin/js/jquery.themepunch.revolution.min.js"></script>

	<script src="<?= THEMEURL ?>include/rs-plugin/js/extensions/revolution.extension.video.min.js"></script>
	<script src="<?= THEMEURL ?>include/rs-plugin/js/extensions/revolution.extension.slideanims.min.js"></script>
	<script src="<?= THEMEURL ?>include/rs-plugin/js/extensions/revolution.extension.actions.min.js"></script>
	<script src="<?= THEMEURL ?>include/rs-plugin/js/extensions/revolution.extension.layeranimation.min.js"></script>
	<script src="<?= THEMEURL ?>include/rs-plugin/js/extensions/revolution.extension.kenburn.min.js"></script>
	<script src="<?= THEMEURL ?>include/rs-plugin/js/extensions/revolution.extension.navigation.min.js"></script>
	<script src="<?= THEMEURL ?>include/rs-plugin/js/extensions/revolution.extension.parallax.min.js"></script>

	<!-- <script src="<?= THEMEURL ?>js/plugins.cookie.js"></script> -->

	<!-- <script>

		var cal = $( '#calendar' ).calendario( {
				onDayClick : function( $el, $contentEl, dateProperties ) {

					for( var key in dateProperties ) {
						console.log( key + ' = ' + dateProperties[ key ] );
					}

					$('#clicked-month').html( dateProperties[ 'month' ] );
					$('#clicked-day').html( dateProperties[ 'day' ] );

				},
				caldata : canvasEvents
			} ),
			$month = $( '#calendar-month' ).html( cal.getMonthName() ),
			$year = $( '#calendar-year' ).html( cal.getYear() );

		$( '#calendar-next' ).on( 'click', function() {
			cal.gotoNextMonth( updateMonthYear );
		} );
		$( '#calendar-prev' ).on( 'click', function() {
			cal.gotoPreviousMonth( updateMonthYear );
		} );
		$( '#calendar-current' ).on( 'click', function() {
			cal.gotoNow( updateMonthYear );
		} );

		function updateMonthYear() {
			$month.html( cal.getMonthName() );
			$year.html( cal.getYear() );
		}

		skrollr.init({
			forceHeight: false
		});

	</script> -->  

	<?php

	


	?>

	<script>
		document.querySelectorAll('.menu-link').forEach(link => {
			link.addEventListener('click', function(e) {
				e.preventDefault(); // Impedisce il comportamento predefinito del link

				const targetID = this.getAttribute('href'); // Ottiene l'ID della sezione
				const targetSection = document.querySelector(targetID); // Seleziona la sezione corrispondente

				// Scroll animato verso la sezione corrispondente
				targetSection.scrollIntoView({
					behavior: 'smooth' // Scroll fluido
				});
			});
		});
	</script>

	<script>
		$(document).ready(function() {

			// lang switcher
			$(document).on('click', 'a.langchange', function(e) {

				e.preventDefault();

				Cookies.set("SITE_LANG", $(this).data('lang'), {
					expires: 120,
					path: '/'
				});

				var target = $(this).attr('href');
				window.location.href = target;
				return false
			});

			$(document).on('click', "a.countrychange", function() {

				var option = $(this);

				Cookies.set("SITE_LANG", option.data('lang'), {
					expires: 120,
					path: '/'
				});

				Cookies.set("SITE_COUNTRY", option.data('country'), {
					expires: 120,
					path: '/'
				});

				var target = option.attr('href');
				window.location.href = target;
				return false;

			});

			$(document).on('click', '.setcookie', function() {
				Cookies.set("SITE_COUNTRY_SET", true, {
					expires: 120,
					path: '/'
				});
			});
		});
	</script>

	<?php
	if (!empty($frontend->page_id)) {
		require_once(APP . "lib/popups.class.php");

		$popup = new Popups();
		$elem = $popup->getFEPopup($frontend->page_id, 'page');

		if (!empty($elem['fk_popup_id'])) { ?>
			<style>
				.white-popup {
					position: relative;
					background: #FFF;
					padding: 20px;
					width: auto;
					max-width: 500px;
					margin: 20px auto;
				}
			</style>
			<?php
			$db->update("popups", array('visualization' =>  $elem['visualization'] + 1), "id='{$elem['fk_popup_id']}'");
			$type = $elem['pop_type'];

			if ($type === "image") {
				$src = UPLOADURL . 'popups/' . $elem['image'];
			} else {
				$src = '<div class="white-popup">' . $elem['body'] . '</div>';
			}
			?>

			<script>
				$(document).ready(function() {
					$.magnificPopup.open({
						items: {
							src: '<?= $src ?>'
						},
						type: '<?= $type ?>'
					});
				});
			</script>
	<?php }
	} ?>

	<script>
		$(document).on('click', ".trace_url", function(e) {
			var form_data = new FormData();
			form_data.append('current', window.location.href);
			form_data.append('link', $(this).attr('link-data'));
			form_data.append('type', $(this).attr('link-type'));
			form_data.append('req', 'seo');
			form_data.append('action', 'addClick');
			form_data.append('args[]', [true]);

			$.ajax({
				type: 'post',
				url: "<?= $core->site_url ?>ajax/dispatcher.ajax.php",
				data: form_data,
				processData: false,
				contentType: false,
			});
		});
	</script>
</body>

</html>