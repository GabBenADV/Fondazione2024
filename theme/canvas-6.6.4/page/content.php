<?php
if (!defined('_VALID_PHP'))
	die('Direct access to this location is not allowed.');

global $core, $db, $frontend;
getPageContent();

function getPageContent()
{
	global $frontend;

	$row = $frontend->getPage();

	$checkForm = false;
	if (intval($row['has_form'])) {
		$today = strtotime(date("Y-m-d"));
		if ($today >= strtotime($row['form_start'])) {
			if (!empty($row['form_end'])) {
				if ($today <= strtotime($row['form_end']))
					$checkForm = true;
			} else
				$checkForm = true;
		}
	}
	$fullwidth = (in_array("fullscreen", $frontend->settings) && !in_array("container", $frontend->settings)) ? 'mw-100' : '';

?>

	<!-- Page Title
============================================= -->
	<?php if (!in_array("hiddenheader", $frontend->settings)) { ?>
		<section id="page-title" class="page-title-mini">

			<div class="container clearfix">
				<h1><?= $frontend->title ?></h1>

				<?php $frontend->printBreadcrumb(); ?>
			</div>

		</section>
	<?php } 
	require_once(THEMEDIR.'page/functions/functions.class.php'); 
	//serve api key per visualizzare la mappa
	/*map(); */?>

	<div class="container clearfix p-0 <?= in_array("notopmargin", $frontend->settings)  ? "mt-0" : "mt-4" ?> <?= $fullwidth ?>">
		<?php if (in_array("fullscreen", $frontend->settings)) { ?>
			<div class="content nobottommargin clearfix">
			<?php } else { ?>
				<div class="row gutter-40 col-mb-60 mx-auto">
					<div class="postcontent col-lg-9">

					<?php } ?>
					<?php if (!empty($row['abstract']) && $row['isapp'] != 1) { ?>

						<div class="col-12">
							<?= cleanOut($row['abstract']); ?>
						</div>
						<div class="line line-sm"></div>

					<?php } ?>
					<div class="col-12">
						<?php if ($row['isapp'] != 1) {
							echo cleanOut($row['body']);
						} ?>
					</div>
					<?php if ($row['isapp'] == 2 || $row['isapp'] == 1) {
						include($row['file']);
					} ?>
					<?php if($row['isapp']==3){ 
						include('onepage.php');
					} ?>

					<?php if ($checkForm) {
						$fk_table_id = "pages";
						$fk_record_id = $row['fk_page_id'];
					?>
						<div class="col">
							<?php require_once(THEMEDIR . "page/forms/page_form.php"); ?>
						</div>
					<?php } ?>

					<?php if (in_array("comments", $frontend->settings)) {
						require_once(THEMEDIR . "page/forms/comments.php");
						getCommentsScript($row['fk_page_id']);
					} ?>

					</div>

					<!-- Sidebar
	============================================= -->
					<?php if (!in_array("fullscreen", $frontend->settings)) {  ?>

						<div class="sidebar col-lg-3">

							<div class="sidebar-widgets-wrap">

								<div class="widget widget_links widget-li-noicon clearfix">

									<?php
									$attachs = $frontend->getAttachment();
									if (!empty($attachs)) { 
										require_once(THEMEDIR.'page/functions/functions.class.php'); loadAttachments($attachs); ?>
									
									<br>
									<?php }
									$gallery = $frontend->getPhotogallery();
									portfolioCarousel($gallery);
									
									/*if (!empty($gallery) > 0) { ?>
										<div data-lightbox="gallery" class="mb-3">
											<?php
											$first = true;
											foreach ($gallery as $image) {
												if ($first) { ?>
													<a href="<?= $image['img']; ?>" class="thumb-info" data-lightbox="gallery-item" title="<?= $image['description'] ?>">
														<button class="button button-mini text-white m-0 photogallery_btn" type="button"><i class="fa fa-camera"></i> Photogallery
														</button>
													</a>
												<?php
													$first = false;
												} else { ?>
													<a href="<?= $image['img']; ?>" data-lightbox="gallery-item" class="thumb-info d-none" title="<?= $image['description'] ?>"></a>
											<?php }
											} ?>
										</div>
									<?php }*/ ?>
									<br>
									<?php
									$correlati = $frontend->getRelatedPages();

									if (!empty($correlati)) { ?>
										<div class="related_pages widget_links clearfix">
											<h4 class="mb-2">Voci correlate</h4>
											<ul>
												<?php foreach ($correlati as $correlato) {
													if (!empty($frontend->menu_link[$correlato]['link'])) { ?>
														<li><a class='trace_url' link-type='page' link-data='<?= $frontend->menu_link[$correlato]['name'] ?>' href="<?= $frontend->menu_link[$correlato]['link'] ?>" <?= !empty($frontend->menu_link[$correlato]['target']) ? "target='{$frontend->menu_link[$correlato]['target']}'" : "" ?>><?= $frontend->menu_link[$correlato]['name'] ?></a></li>
													<?php } else { ?>
														<li><a><?= $frontend->menu_link[$correlato]['name'] ?></a></li>
												<?php }
												} ?>
											</ul>
										</div>
									<?php }
									?>

								</div>

							</div>

						</div>
				</div>
			</div>
		<?php } ?>
	</div>
<?php } ?>