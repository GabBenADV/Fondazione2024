<?php

/**
 * Class Paginator
 */
if (!defined('_VALID_PHP'))
	die('Direct access to this location is not allowed.');

class Paginator
{
	public $items_per_page;
	public $items_total;
	public $num_pages;
	public $limit;
	public $default_ipp;
	public $lowlb;
	public $highlb;
	public $mid_range;
	protected $low;
	protected $high;
	protected $return;
	protected $querystring;
	protected $current_page;

	/**
	 * Paginator::__construct()
	 *
	 * @return
	 */
	function __construct()
	{
		global $core;

		$this->current_page = 1;
		$this->mid_range = 7;
		$this->default_ipp = $core->frontend_perpage;
		$this->items_per_page = (!empty($_GET['ipp'])) ? sanitize($_GET['ipp']) : $this->default_ipp;
	}

	/**
	 * Paginator::paginate()
	 *
	 * @param bool $path
	 * @return
	 */
	function paginate($path = false)
	{
		global $core, $langs;

		if (!is_numeric($this->items_per_page) || $this->items_per_page <= 0)
			$this->items_per_page = $this->default_ipp;
		$this->num_pages = ceil(intval($this->items_total) / intval($this->items_per_page));

		$this->current_page = intval(sanitize(get('pg')));
		if ($this->current_page < 1 or !is_numeric($this->current_page))
			$this->current_page = 1;
		if ($this->current_page > $this->num_pages)
			$this->current_page = $this->num_pages;
		$prev_page = $this->current_page - 1;
		$next_page = $this->current_page + 1;

		if ($_GET) {
			$args = explode("&amp;", $_SERVER['QUERY_STRING']);
			foreach ($args as $arg) {
				$keyval = explode("=", $arg);
				if ($keyval[0] != "pg" && $keyval[0] != "ipp")
					$this->querystring .= "&amp;" . sanitize($arg);
			}
		}

		if ($_POST) {
			foreach ($_POST as $key => $val) {
				if ($key != "pg" && $key != "ipp")
					$this->querystring .= "&amp;$key=" . sanitize($val);
			}
		}

		if ($this->num_pages > 1) {
			if ($this->current_page != 1 && $this->items_total >= $this->default_ipp) {
				if ($path && $core->seo) {
					$this->return = "<a href=\"" . $path . $prev_page . "-" . $this->items_per_page . ".html\"> << </a>";
				} else {
					$this->return = "<a href=\"$_SERVER[PHP_SELF]?pg=$prev_page&amp;ipp=$this->items_per_page$this->querystring\"> << </a>";
				}
			} else {
				$this->return = "<span class=\"disabled\"> << </span>";
			}

			$this->start_range = $this->current_page - floor($this->mid_range / 2);
			$this->end_range = $this->current_page + floor($this->mid_range / 2);

			if ($this->start_range <= 0) {
				$this->end_range += abs($this->start_range) + 1;
				$this->start_range = 1;
			}
			if ($this->end_range > $this->num_pages) {
				$this->start_range -= $this->end_range - $this->num_pages;
				$this->end_range = $this->num_pages;
			}
			$this->range = range($this->start_range, $this->end_range);

			for ($i = 1; $i <= $this->num_pages; $i++) {
				if ($this->range[0] > 2 && $i === $this->range[0])
					$this->return .= "&nbsp;&nbsp;...&nbsp;";

				if ($i === 1 or $i == $this->num_pages or in_array($i, $this->range)) {
					if ($i == $this->current_page) {
						$this->return .= "<a href=\"#\" title=\"" . _PAG_GOTO . " $i " . _PAG_OF . " $this->num_pages\" class=\"current\">$i</a>";
					} else {
						if ($path && $core->seo) {
							$this->return .= "<a title=\"" . _PAG_GOTO . " $i " . _PAG_OF . " $this->num_pages\" href=\"" . $path . $i . "-" . $this->items_per_page . ".html\">$i</a>";
						} else {
							$this->return .= "<a title=\"" . _PAG_GOTO . " $i " . _PAG_OF . " $this->num_pages\" href=\"$_SERVER[PHP_SELF]?pg=$i&amp;ipp=$this->items_per_page$this->querystring\">$i</a>";
						}
					}
				}
				if ($this->range[$this->mid_range - 1] < $this->num_pages - 1 && $i == $this->range[$this->mid_range - 1])
					$this->return .= "&nbsp;&nbsp;...&nbsp;";
			}
			if ($this->current_page != $this->num_pages && $this->items_total >= $this->default_ipp) {
				if ($path && $core->seo) {
					$this->return .= "<a href=\"" . $path . $next_page . "-" . $this->items_per_page . ".html\"> >> </a>\n";
				} else {
					$this->return .= "<a href=\"$_SERVER[PHP_SELF]?pg=$next_page&amp;ipp=$this->items_per_page$this->querystring\"> >> </a>\n";
				}
			} else {
				$this->return .= "<span class=\"disabled\"> >> </span>";
			}
		} else {
			for ($i = 1; $i <= $this->num_pages; $i++) {
				if ($i == $this->current_page) {
					$this->return .= "<a href=\"#\" class=\"current\">$i</a>";
				} else {
					if ($path && $core->seo) {
						$this->return .= "<a href=\"" . $path . $i . "-" . $this->items_per_page . ".html\">$i</a>";
					} else {
						$this->return .= "<a href=\"$_SERVER[PHP_SELF]?pg=$i&amp;ipp=$this->items_per_page$this->querystring\">$i</a>";
					}
				}
			}
		}

		$this->low = ($this->current_page - 1) * $this->items_per_page;
		$this->high = $this->current_page * $this->items_per_page - 1;
		$this->lowlb = (($this->current_page - 1) * $this->items_per_page) + 1;
		$this->highlb = $this->current_page * $this->items_per_page;
		if ($this->highlb > $this->items_total)
			$this->highlb = $this->items_total;
		$this->limit = array($this->low, $this->items_per_page);
	}

	/**
	 * Paginator::items_per_page()
	 *
	 * @return
	 */
	public function items_per_page()
	{

		$items = '';
		$ipp_array = array(10, 25, 50, 100);
		foreach ($ipp_array as $ipp_opt)
			$items .= ($ipp_opt == $this->items_per_page) ? "<option selected=\"selected\" value=\"$ipp_opt\">$ipp_opt</option>\n" : "<option value=\"$ipp_opt\">$ipp_opt</option>\n";
		return "<label>" . _PAG_SHOW . " <select onchange=\"window.location='$_SERVER[PHP_SELF]?pg=1&amp;ipp='+this[this.selectedIndex].value+'$this->querystring';return false\" size=\"1\" name=\"data_table_length\">$items</select> " . _PAG_ENTRIES . "</label>\n";
	}

	public function select_img($colonna)
	{

		if (isset($_GET['ordered']) && $_GET['ordered'] === "DESC" && $_GET['sorted'] === $colonna) {
			$pager = "/admincp/js/datatables/images/sort_desc.gif";
		} else if (isset($_GET['ordered']) && $_GET['ordered'] === "ASC" && $_GET['sorted'] === $colonna) {
			$pager = "/admincp/js/datatables/images/sort_asc.gif";
		} else {
			$pager = "/admincp/js/datatables/images/sort_both_w.gif";
		}
		return ($pager);
	}


	public function getCurrentPage()
	{
		return ($this->current_page);
	}
	public function getItemsPerPage()
	{
		return ($this->items_per_page);
	}

	/**
	 * Paginator::jump_menu()
	 *
	 * @return
	 */
	public function jump_menu()
	{
		$option = '';
		for ($i = 1; $i <= $this->num_pages; $i++) {
			$option .= ($i == $this->current_page) ? "<option value=\"$i\" selected=\"selected\">$i</option>\n" : "<option value=\"$i\">$i</option>\n";
		}
		return "<strong>" . _PAG_GOTO . "</strong>: <select class=\"custombox\" onchange=\"window.location='$_SERVER[PHP_SELF]?pg='+this[this.selectedIndex].value+'&amp;ipp=$this->items_per_page$this->querystring';return false\" style=\"min-width:50px\">$option</select>\n";
	}

	/**
	 * Paginator::display_pages()
	 *
	 * @return
	 */
	function display_pages()
	{

		return ($this->items_total > $this->default_ipp) ? $this->return : "";
	}

	function paginateAjax($path = false)
	{
		global $core;

		if (!is_numeric($this->items_per_page) || $this->items_per_page <= 0)
			$this->items_per_page = $this->default_ipp;
		$this->num_pages = ceil($this->items_total / $this->items_per_page);

		$this->current_page = intval(sanitize(get('pg')));
		if ($this->current_page < 1 or !is_numeric($this->current_page))
			$this->current_page = 1;
		if ($this->current_page > $this->num_pages)
			$this->current_page = $this->num_pages;
		$prev_page = $this->current_page - 1;
		$next_page = $this->current_page + 1;

		if ($_GET) {
			foreach ($_GET as $key => $val) {
				if (!in_array($key, array('pg', 'ipp', 'pagename', 'lang')))
					$this->querystring .= "&amp;$key=" . sanitize($val);
			}
		}

		if ($_POST) {
			foreach ($_POST as $key => $val) {
				if (!in_array($key, array('pg', 'ipp', 'pagename', 'lang')))
					$this->querystring .= "&amp;$key=" . sanitize($val);
			}
		}

		if ($this->num_pages > 1) {
			if ($this->current_page != 1 && $this->items_total >= $this->default_ipp) {
				if ($path && $core->seo) {
					$this->return = "<a rel=\"paginator_page_first\" name=\"paginator_page_first\" href=\"" . $path . $prev_page . "-" . $this->items_per_page . ".html\"> << </a>";
				} else {
					$this->return = "<a rel=\"paginator_page_first\" name=\"paginator_page_num\" href=\"#\"> << </a>";
				}
			} else {
				$this->return = "<span class=\"disabled\"> << </span>";
			}

			$this->start_range = $this->current_page - floor($this->mid_range / 2);
			$this->end_range = $this->current_page + floor($this->mid_range / 2);

			if ($this->start_range <= 0) {
				$this->end_range += abs($this->start_range) + 1;
				$this->start_range = 1;
			}
			if ($this->end_range > $this->num_pages) {
				$this->start_range -= $this->end_range - $this->num_pages;
				$this->end_range = $this->num_pages;
			}
			$this->range = range($this->start_range, $this->end_range);

			for ($i = 1; $i <= $this->num_pages; $i++) {

				if ($this->range[0] > 2 && $i === $this->range[0])
					$this->return .= "&nbsp;&nbsp;...&nbsp;";

				if ($i == 1 or $i == $this->num_pages or in_array($i, $this->range)) {
					if ($i == $this->current_page) {
						$this->return .= "<a href=\"#\" title=\"" . _PAG_GOTO . " $i " . _PAG_OF . " $this->num_pages\" class=\"current\">$i</a>";
					} else {
						if ($path && $core->seo) {
							$this->return .= "<a title=\"" . _PAG_GOTO . " $i " . _PAG_OF . " $this->num_pages\" href=\"" . $path . $i . "-" . $this->items_per_page . ".html\">$i</a>";
						} else {
							$this->return .= "<a rel=\"paginator_page_num\" id=\"" . $i . "\" name=\"paginator_page_num\" title=\"" . _PAG_GOTO . " $i " . _PAG_OF . " $this->num_pages\" href=\"#\">$i</a>";
						}
					}
				}
				if ($this->range[$this->mid_range - 1] < $this->num_pages - 1 && $i === $this->range[$this->mid_range - 1])
					$this->return .= "&nbsp;&nbsp;...&nbsp;";
			}
			if ($this->current_page != $this->num_pages && $this->items_total >= $this->default_ipp) {
				if ($path && $core->seo) {
					$this->return .= "<a href=\"" . $path . $next_page . "-" . $this->items_per_page . ".html\"> >> </a>\n";
				} else {
					$this->return .= "<a rel=\"paginator_page_last\" id=\"" . $i . "\" name=\"paginator_page_last\" href=\"#\"> >> </a>\n";
				}
			} else {
				$this->return .= "<span class=\"disabled\"> >> </span>";
			}
		} else {
			for ($i = 1; $i <= $this->num_pages; $i++) {
				if ($i == $this->current_page) {
					$this->return .= "<a href=\"#\" class=\"current\">$i</a>";
				} else {
					if ($path && $core->seo) {
						$this->return .= "<a href=\"" . $path . $i . "-" . $this->items_per_page . ".html\">$i</a>";
					} else {
						$this->return .= "<a id=\"" . $i . "\" name=\"paginator_page_num\" href=\"#\">$i</a>";
					}
				}
			}
		}
		$this->low = ($this->current_page - 1) * $this->items_per_page;
		$this->high = $this->current_page * $this->items_per_page - 1;
		$this->lowlb = (($this->current_page - 1) * $this->items_per_page) + 1;
		$this->highlb = $this->current_page * $this->items_per_page;
		if ($this->highlb > $this->items_total)
			$this->highlb = $this->items_total;
		$this->limit = " LIMIT $this->low,$this->items_per_page";
	}
}
