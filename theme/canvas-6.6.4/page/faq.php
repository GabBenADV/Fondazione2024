<?php require_once(APP . 'lib/faq.class.php');
$profile_id = 1; //Id del profilo da utilizzare, in questo caso quello pubblico
$faq = new Faq();
global $core;
?>

<script type="text/javascript" src="<?= THEMEURL ?>js/components/star-rating.js"></script>
<script type="text/javascript" src="<?= THEMEURL ?>js/plugins.isotope.js"></script>
<link rel="stylesheet" href="<?= THEMEURL ?>css/components/bs-rating.css" type="text/css" />


<!-- SIDEBAR -->
<div class='row'>
	<div class="col-lg-3 col-md-4 col-sm-12">
		<div class="sidebar-widgets-wrap">
			<div class="widget widget-filter-links clearfix w-100">
				<input class="form-control bottommargin-xs" id="espFilter" placeholder="<?= getLabel('_SEARCH') ?>">
				<br>
				<h4 class="red_el"><?= getLabel('FAQ_CAT') ?></h4>
				<!-- Filter Items -->
				<ul id="filters" class="custom-filter" data-container="#faq" data-active-class="active-filter">
					<li class="widget-filter-reset active-filter mt-3"><a href="#" class="fil" data-filter="*"><?= getLabel('_FAQ_ALL') ?></a></li>
					<?php $cats = $faq->getCategoriesFE($profile_id);
					if (is_array($cats)) {
						foreach ($cats as $key => $c) { ?>
							<li><a class="fil" href="#" data-filter=".faq_<?= $key ?>"><strong><?= $c ?></strong></a></li>
					<?php }
					} ?>
				</ul>
				<!-- End Filter Items -->
				<div class="bottommargin-sm visible-xs"></div>
			</div>
		</div>
	</div>
	<!-- END SIDEBAR -->
	<div id="faq" class="faqs col-lg-9 col-md-8 col-sm-12 col-md-offset-4 col-lg-offset-3">
		<?php $questions = $faq->getQuestionsFE($profile_id);
		if (is_array($questions)) {
			foreach ($questions as $q) {
				$cat = explode(',', $q['fk_cat_id']); ?>
				<div class="toggle toggle-border w-100
				<?php foreach ($cat as $c) {
					echo 'faq_' . $c;
					if ($c != end($cat)) echo ' ';
				} ?>">
					<div class="toggle-header" rel="<?= $q['id'] ?>">
						<div class="toggle-icon">
							<i class="toggle-closed icon-line-plus"></i>
							<i class="toggle-open icon-line-minus"></i>
						</div>
						<div class="toggle-title">
							<?= $q['qt'] ?>
						</div>
					</div>
					<div class="toggle-content">
						<?= html_entity_decode($q['at']) ?>
						<input type="number" rel="<?= $q['id'] ?>" id="input-id" class="rating rating-<?= $q['id'] ?>" data-symbol="&#xe667;" min='0' max='5' step='.5' data-size="sm" data-glyphicon="false" data-rating-class="fontawesome-icon">
						<div class="confirm-<?= $q['id'] ?>"></div>
					</div>
				</div>
		<?php }
		} ?>
	</div>
</div>
<style>
	.togglec>p {
		margin-bottom: 10px !important;
	}
</style>
<script>
	jQuery(document).ready(function($) {

		var qsRegex;
		var buttonFilter;

		// init Isotope
		var $grid = $('#faq').isotope({
			itemSelector: '.faq',
			transitionDuration: '0.200s',
			layoutMode: 'vertical',
		});

		$('.fil').on('click', function() {
			buttonFilter = $(this).attr('data-filter');
			$('#espFilter').val('');
			$grid.isotope({
				filter: function() {
					var $this = $(this);
					var searchResult = qsRegex ? $this.text().match(qsRegex) : true;
					var buttonResult = buttonFilter ? $this.is(buttonFilter) : true;
					return searchResult && buttonResult;
				}
			});
		});

		// use value of search field to filter
		var $quicksearch = $('#espFilter').keyup(debounce(function() {
			qsRegex = new RegExp($quicksearch.val(), 'gi');
			$grid.isotope({
				filter: function() {
					var $this = $(this);
					var searchResult = qsRegex ? $this.text().match(qsRegex) : true;
					var buttonResult = buttonFilter ? $this.is(buttonFilter) : true;
					return searchResult && buttonResult;
				}
			});
		}));

		// debounce so filtering doesn't happen every millisecond
		function debounce(fn, threshold) {
			var timeout;
			return function debounced() {
				if (timeout) {
					clearTimeout(timeout);
				}

				function delayed() {
					fn();
					timeout = null;
				}
				setTimeout(delayed, threshold || 100);
			};
		}

		$('.custom-filter:not(.no-count)').children('li:not(.widget-filter-reset)').each(function() {
			var element = $(this),
				elementFilter = element.children('a').attr('data-filter'),
				elementFilterContainer = element.parents('.custom-filter').attr('data-container');
			elementFilterCount = Number(jQuery(elementFilterContainer).find(elementFilter).length);
			element.append('<span>' + elementFilterCount + '</span>');
		});

		$('.togglet').on('click', function() {

			var q_id = $(this).attr("rel");
			var form_data = new FormData();
			form_data.append('req', 'faq');
			form_data.append('action', 'addVisual');
			form_data.append('question_id', q_id);

			if ($(this).parent().find('.togglec').css('display') == 'none') {
				$.ajax({
					type: 'post',
					url: "<?= $core->site_url ?>ajax/dispatcher.ajax.php",
					data: form_data,
					processData: false,
					contentType: false
				});
			}

			setTimeout(function() {
				$grid.isotope('layout');
			}, 300);
		});

		$('.rating').on('change', function() {
			var q_id = $(this).attr("rel");
			var value = $(this).val();

			var form_data = new FormData();
			form_data.append('req', 'faq');
			form_data.append('action', 'addRating');
			form_data.append('question_id', q_id);
			form_data.append('value', value);

			$.ajax({
				type: 'post',
				url: "<?= $core->site_url ?>ajax/dispatcher.ajax.php",
				data: form_data,
				processData: false,
				contentType: false,
				success: function(data) {
					$(".rating-" + q_id).parent().parent().hide();
					$(".confirm-" + q_id).html(data).fadeIn(100);
					setTimeout(function() {
						$grid.isotope('layout');
					}, 300);
				}
			});
		});
	});
</script>