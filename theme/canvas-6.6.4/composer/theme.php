<?php
if (!defined('_VALID_PHP'))
	die('Direct access to this location is not allowed.');

class Theme
{
	private $is_content;

	function __construct()
	{
		global $db;

		$this->is_content = $db->select('cnt_contents', 'A', "is_content = 1", 'id');
		$this->is_content = getIndexedArray($this->is_content, null, 'id');
	}
	public function printMenu_canvas311($array, $classmenu = "", $breadcrumb = "", $isSubmenu = false)
	{
		global $frontend, $langs;

		if (is_array($array) && !empty($array)) {
			$isRoot = $array[0]['parent_id'] == 0; // Guardo se il primo elemento arriva dalla radice

			if ($isRoot) { ?>
				<nav class="<?= $classmenu ?>">
					<ul class="<?= $isSubmenu ? 'sub-' : '' ?>menu-container border-right-0">
					<?php
				} else { ?>
						<ul class="sub-menu-container">
						<?php }
					foreach ($array as $element) {
						if (!empty($element['anchor']))
							$anchor = '#' . $element['anchor'];
						else
							$anchor = '';

						$curr_bread = $breadcrumb . $element['page_slug'];
						$usable_breadcrumb = $langs->frontend_url . $breadcrumb;
						switch ($element['content_type']) {
							case '1':
								$link = '#';
								break;
							case '4':
								$link =  $element['link'] . $anchor;
								break;
							case '2':
								$link =  $usable_breadcrumb . $element['page_slug'] . $anchor;
								break;
							default:
								if ((in_array($element['content_type'], $this->is_content) && $element['record_id'] != 0) ||  !in_array($element['content_type'], $this->is_content))
									$link =  $usable_breadcrumb . $element['page_slug'] . $anchor;
								else
									$link = '#';
								break;
						}
						$frontend->menu_link[$element['id']] = array('name' => $element['name'], 'link' => $link, 'target' => !empty($element['target']) ? $element['target'] : '');
						?>
							<li class="menu-item">
								<a class="menu-link" href="<?= $link ?>" <?= !empty($element['target']) ? 'target="' . $element['target'] . '"' : '' ?>>
									<div><?= $element['name'] ?></div>
								</a>
								<?php
								if (!empty($element['submenu'])) {
									$this->printMenu_canvas311($element['submenu'], "", $curr_bread . '/', true);
								}
								?>
							</li>
						<?php
					} ?>
						</ul>
						<?php if ($isRoot) { ?>
				</nav>
			<?php } ?>
<?php
		}
	}
}

// Singleton load
if (!isset($theme)) {
	$theme = new Theme();
}
?>