<?php

/**
 * Class ThemePaginator extends standard Paginator
 */
if (!defined('_VALID_PHP'))
    die('Direct access to this location is not allowed.');

include APP . 'lib/paginator.class.php';

class ThemePaginator extends Paginator
{
    /**
     * paginate
     * @see Paginator::paginate()
     */
    function paginate($path = false)
    {
        global $core, $langs;

        if (!is_numeric($this->items_per_page) || $this->items_per_page <= 0)
            $this->items_per_page = $this->default_ipp;
        $this->num_pages = ceil($this->items_total / $this->items_per_page);

        $this->current_page = isset($_GET['pg']) ? intval(sanitize($_GET['pg'])) : 1;
        if ($this->current_page < 1 || !is_numeric($this->current_page))
            $this->current_page = 1;
        if ($this->current_page > $this->num_pages)
            $this->current_page = $this->num_pages;
        $prev_page = $this->current_page - 1;
        $next_page = $this->current_page + 1;

        if ($_GET) {
            foreach ($_GET as $key => $val) {
                if (!in_array($key, array('pg', 'ipp', 'pagename', 'lang')))
                    $this->querystring .= "$key=" . sanitize($val) . "&amp;";
            }
        }

        if ($_POST) {
            foreach ($_POST as $key => $val) {
                if (!in_array($key, array('pg', 'ipp', 'pagename', 'lang')))
                    $this->querystring .= "$key=" . sanitize($val) . "&amp;";
            }
        }
        if (!empty($this->querystring))
            $this->querystring = substr($this->querystring, 0, -5);

        if ($this->num_pages > 1) {
            if ($this->current_page != 1 && $this->items_total >= $this->default_ipp) {
                if ($path && $core->seo) {
                    $link = $path . $prev_page . "-" . $this->items_per_page;
                } else {
                    if ($prev_page == 1) {
                        $cLink = !empty($this->querystring) ? "?{$this->querystring}" : "";
                        $link = "{$langs->frontend_url}{$_GET['pagename']}{$cLink}";
                    } else {
                        $cLink = !empty($this->querystring) ? "&amp;{$this->querystring}" : "";
                        $link = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) . "?pg=$prev_page&amp;ipp={$this->items_per_page}{$cLink}";
                    }
                }

                $this->return = '<li class="page-item"><a class="page-link" href="' . $link . '">&laquo;</a></li>';
            } else {
                $this->return = '<li class="page-item"><a class="page-link" href="#">&laquo;</a></li>';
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
                if ($this->range[0] > 2 && $i == $this->range[0])
                    $this->return .= '<li class="page-item"><a class="page-link" href="#">…</a></li>';

                if ($i == 1 || $i == $this->num_pages or in_array($i, $this->range)) {
                    if ($i == $this->current_page) {
                        $this->return .= '<li class="active page-item"><a class="page-link" href="#" title="' . str_replace("NUMERO", $i, getLabel("PAG_GOTO")) . ' ' . $this->num_pages . '">' . $i . '</a></li>';
                    } else {
                        if ($path && $core->seo) {
                            $link = $path . $i . "-" . $this->items_per_page;
                        } else {
                            if ($i == 1) {
                                $cLink = !empty($this->querystring) ? "?{$this->querystring}" : "";
                                $link = "{$langs->frontend_url}{$_GET['pagename']}{$cLink}";
                            } else {
                                $cLink = !empty($this->querystring) ? "&amp;{$this->querystring}" : "";
                                $link = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) . "?pg=$i&amp;ipp=$this->items_per_page{$cLink}";
                            }
                        }

                        $this->return .= '<li class="page-item"><a class="page-link" title="' . str_replace("NUMERO", $i, getLabel("PAG_GOTO")) . ' ' . $this->num_pages . '" href="' . $link . '">' . $i . '</a></li>';
                    }
                }
                if ($this->range[$this->mid_range - 1] < $this->num_pages - 1 && $i == $this->range[$this->mid_range - 1])
                    $this->return .= '<li class="page-item"><a href="#">…</a></li>';
            }
            if ($this->current_page != $this->num_pages && $this->items_total >= $this->default_ipp) {
                if ($path && $core->seo) {
                    $link = $path . $next_page . "-" . $this->items_per_page;
                } else {
                    $cLink = !empty($this->querystring) ? "&amp;{$this->querystring}" : "";
                    $link = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) . "?pg=$next_page&amp;ipp=$this->items_per_page{$cLink}";
                }

                $this->return .= '<li class="page-item"><a class="page-link" href="' . $link . '">&raquo;</a></li>';
            } else {
                $this->return .= '<li class="page-item"><a class="page-link" href="#">&raquo;</a></li>';
            }
        } else {
            for ($i = 1; $i <= $this->num_pages; $i++) {
                if ($i == $this->current_page) {
                    $this->return .= '<li class="active"><a href="#">' . $i . '</a>';
                } else {
                    if ($path && $core->seo) {
                        $link = $path . $i . "-" . $this->items_per_page;
                    } else {
                        $cLink = !empty($this->querystring) ? "&amp;{$this->querystring}" : "";
                        $link = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) . "?pg=$i&amp;ipp=$this->items_per_page{$cLink}";
                    }

                    $this->return .= '<li><a href="' . $link . '">' . $i . '</a></li>';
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
}
