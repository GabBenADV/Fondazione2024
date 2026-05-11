<?php

/**
 * Utilità per SEO
 */
if (!defined('_VALID_PHP')) die('Direct access to this location is not allowed.');

class Seo
{

	public function createSitemap()
	{
		global $db, $core, $langs;

		$language = getIndexedArray($langs->getSiteLanguages(), null, 'symbol');
		sort($language, SORT_STRING);
		$language = array("it");
		require_once(LIB . 'labels.class.php');
		$lbl = new Labels();

		require_once(LIB . "simplehtmldom_1_9_1/simple_html_dom.php");
		$html = new simple_html_dom();

		$xw = xmlwriter_open_memory();
		xmlwriter_set_indent($xw, 1);
		xmlwriter_start_document($xw, '1.0', 'UTF-8');
		xmlwriter_write_pi($xw, 'xml-stylesheet', 'href="assets/style-sitemap.xsl" type="text/xsl"');

		xmlwriter_start_element($xw, 'urlset');
		xmlwriter_write_attribute($xw, 'xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');
		xmlwriter_write_attribute($xw, 'xmlns:xhtml', 'http://www.w3.org/1999/xhtml');
		xmlwriter_write_attribute($xw, 'xmlns:image', 'http://www.google.com/schemas/sitemap-image/1.1');
		xmlwriter_write_attribute($xw, 'xmlns:video', 'http://www.google.com/schemas/sitemap-video/1.1');

		$pages = getValues("id", $core->t_pages, "id NOT IN (SELECT fk_page_id FROM {$core->t_pages_s_lnk} sl JOIN {$core->t_pages_s} s ON s.id=sl.fk_setting_id WHERE s.name IN ('ghostpage', 'login'))");

		//Sitemap Per le pagine
		foreach ($pages as $p) {
			$lngUsed = array();

			for ($i = 0, $counter = count($language) ; $i < $counter && empty($lngUsed); $i++) {
				$url = $starturl = getPageUrl($p['id'], $language[$i]);

				if (!empty($url)) {
					$lngUsed[] = $language[$i];
					xmlwriter_start_element($xw, 'url');
					xmlwriter_start_element($xw, 'loc');
					xmlwriter_text($xw, $url);
					xmlwriter_end_element($xw); //END LOC
					for ($k = 0, $counter2= count($language); $k < $counter2; $k++) {
						if (!in_array($language[$k], $lngUsed)) {
							$url = getPageUrl($p['id'], $language[$k]);
							//var_dump($url, $p['id'], $language[$k]);
							if (!empty($url)) {
								$lngUsed[] = $language[$k];
								xmlwriter_start_element($xw, 'xhtml:link');
								xmlwriter_write_attribute($xw, 'rel', 'alternate');
								xmlwriter_write_attribute($xw, 'hreflang', $language[$k]);
								xmlwriter_write_attribute($xw, 'link', $url);
								xmlwriter_end_element($xw); //END Link
							}
						}
					}

					//Estrapolo le immagini
					$pagecode = file_get_contents($starturl);
					$pagecode = str_get_html($pagecode);
					$imgs_filtered = array();
					$imgs = $pagecode->find('img');
					if (!empty($imgs)) {
						foreach ($imgs as $i) {
							if (!empty($i))
								if (strpos($i->attr['src'], "icons") === FALSE && strpos($i->attr['src'], "logo") === FALSE)
									$imgs_filtered[] = $i->attr['src'];
						}
					}
					if (!empty($imgs_filtered)) {
						foreach ($imgs_filtered as $i) {
							xmlwriter_start_element($xw, 'image:image');
							xmlwriter_start_element($xw, 'image:loc');
							xmlwriter_text($xw, $i);
							xmlwriter_end_element($xw); //END LOC
							xmlwriter_end_element($xw); //END IMAGE
						}
					}
					xmlwriter_end_element($xw); //END URL
				}
			}
		}

		xmlwriter_end_element($xw); //END URLSET
		xmlwriter_end_document($xw);
		$xml = xmlwriter_output_memory($xw, true);
		$fp = fopen(APP . "sitemap.xml", "wb");
		fwrite($fp, $xml);
		fclose($fp);
	}

	public function addClick()
	{
		global $db, $appsec, $core;

		$link = $db->escape($_POST['link']);
		$type = $db->escape($_POST['type']);
		$current = $db->escape($_POST['current']);
		$db->insert($core->t_fe_link_stats, array(
			'link-data' => $link,
			'type' => $type,
			'from' => $current,
			'data' => 'NOW()',
			'ip' => $appsec->getIp(),
			'fk_user_id' => isset($_SESSION['member']['uid']) ?  $_SESSION['member']['uid'] : 'null',
		));
	}
}
