<?php
/**
 * AdminCP News Class
 */

if (!defined('_VALID_PHP'))
    die('Direct access to this location is not allowed.');

class News
{
    public $id;

    public function getNewsCategories()
    {
        global $db, $core;
        $catDB = $db->select($core->t_nws_c);
        return getIndexedArray($catDB, 'id', 'local_const', true);
    }

    public function getNewsList()
    {
        global $db, $core;
        return $db->select(
            "{$core->t_nws} n JOIN {$core->t_nws_c} c ON n.fk_cat_id=c.id LEFT JOIN {$core->t_pht} g ON g.fk_table_id='nws_news' AND g.fk_record_id=n.id",
            'A',
            '1=1 GROUP BY n.id ORDER BY date_published DESC',
            'n.*, c.local_const as news_cat, count(g.id) as gallery_counter'
        );
    }

    public function getNewsData($id)
    {
        global $db, $core;

        $news = $db->select($core->t_nws, 'R', "id={$id}");
        $translations = $db->select($core->t_nws_t, 'A', "fk_news_id={$id}");

        foreach ($translations as $t)
            $news['translations'][$t['lang']] = $t;

        return $news;
    }

    public function getCountAttach($id)
    {
        global $db, $core;
        return $db->select("{$core->t_doc_links} att JOIN {$core->t_nws_t} n ON att.fk_record_id=n.id AND fk_table_id='{$core->t_nws_t}'", "S", "n.fk_news_id='{$id}'", "COUNT(*)");
    }

    public function validate()
    {
        global $db, $admincp;

        $checks = array(
            'fk_cat_id' => 'required',
            'date_published' => 'required',
            'container_title' => 'required',
        );
        $admincp->checkPostdata($checks);

        foreach ($_POST['translations'] as $lang => $t) {
            if (isset($t['active']) && empty($t['title']))
                $admincp->msgs['translations[' . $lang . "][title]"] = getLabel('_INVALID_FIELD');
            if (isset($t['active']) && !empty($t['title'])) {
                $slug = $t['slug'] != '' ? paranoia($t['slug']) : paranoia($t['title']);
                
                // cerco nelle pagine
                $and = $_POST['args'][0] == 'update' ? "AND fk_news_id<>{$_POST['id']}" : "";
                $checkp = $db->select("cnt_pages_translations", "S", "slug='$slug'", "COUNT(*)");
                $checkn = $db->select("nws_translations", "S", "slug='$slug'  $and", "COUNT(*)");
                $checke = $db->select("events_translations", "S", "slug='$slug'", "COUNT(*)");
                if ($checkp || $checke || $checkn)
                    $admincp->msgs['translations[' . $lang . "][slug]"] = getLabel('_INVALID_FIELD');
            }
        }

        $admincp->msgStatus();
    }

    public function update()
    {
        global $db, $core, $admincp, $appsec, $user;

        $news_id = sanitize($_POST['id']);
        $oldimage = $db->select($core->t_nws, 'S', "id='{$news_id}'", "image");

        // inserisco un contenitore
        $main_data = array(
            'fk_cat_id' => sanitize($_POST['fk_cat_id']),
            'date_published' => convertDate($_POST['date_published'], false),
            'date_expire' => !empty($_POST['date_expire']) ? convertDate($_POST['date_expire'], false) : 'null',
            'container_title' => sanitize($_POST['container_title']),
            'hidden_header' => isset($_POST['hidden_header']) ? 1 : 0,
            'has_form' => isset($_POST['has_form']) ? 1 : 0,
            'form_start' => 'null',
            'form_end' => 'null',
            'image' => !empty($oldimage) ? $oldimage : "",
        );

        if ($main_data["has_form"]) {
            $main_data['form_start'] = convertDate($_POST['form_start'], false);
            $main_data['form_end'] = !empty($_POST['form_end']) ? convertDate($_POST['form_end'], false) : 'null';
        }

        if (intval($_POST['image-updated-image'])) {
            require_once('files.class.php');
            $files = new Files();
            if (!empty($oldimage))
                $files->deleteFile($oldimage, 'news');
            $image = $files->saveImg($_POST['image'], 'base64', 'news', $_POST['image-name-image']);
            $main_data['image'] = !$image['error'] ? $image['filename'] : "";
        }
        $db->update($core->t_nws, $main_data, "id={$news_id}");

        // inserisco le traduzioni
        foreach ($_POST['translations'] as $lang => $content) {
            $translation_id = $db->select($core->t_nws_t, 'S', "fk_news_id={$news_id} and lang='{$lang}'", 'id');

            $body = str_replace('&lt;img src=', '&lt;img class="img-responsive" src=', sanitize($content['body']));

            $translation_data = array(
                'fk_news_id' => $news_id,
                'lang' => $lang,
                'title' => sanitize($content['title']),
                'slug' => $content['slug'] != '' ? paranoia($content['slug']) : paranoia($content['title']),
                'abstract' => $content['abstract'],
                'body' => $body,
                'active' => isset($content['active']) ? 1 : 0,
                'updatedby' => $user->uid,
                'last_updated' => date('Y-m-d H:i:s')
            );

            !is_null($translation_id) ? $db->update($core->t_nws_t, $translation_data, "id={$translation_id}") : $db->insert($core->t_nws_t, $translation_data);
        }

        $appsec->writeLog("update [id]=$news_id: SUCCESS", "news");
        $admincp->response(true, getLabel('_ACTION_UPDATE_SUCCESS'));
    }

    public function add()
    {
        global $db, $core, $admincp, $appsec, $user;

        // inserisco un contenitore
        $main_data = array(
            'fk_cat_id' => sanitize($_POST['fk_cat_id']),
            'date_published' => convertDate($_POST['date_published'], false),
            'date_expire' => !empty($_POST['date_expire']) ? convertDate($_POST['date_expire'], false) : 'null',
            'container_title' => sanitize($_POST['container_title']),
            'hidden_header' => isset($_POST['hidden_header']) ? 1 : 0,
            'image' => '',
            'has_form' => isset($_POST['has_form']) ? 1 : 0,
            'form_start' => 'null',
            'form_end' => 'null',
        );

        if ($main_data["has_form"]) {
            $main_data['form_start'] = convertDate($_POST['form_start'], false);
            $main_data['form_end'] = !empty($_POST['form_end']) ? convertDate($_POST['form_end'], false) : 'null';
        }

        if (intval($_POST['image-updated-image'])) {
            require_once('files.class.php');
            $files = new Files();
            $image = $files->saveImg($_POST['image'], 'base64', 'news', $_POST['image-name-image']);
            $main_data['image'] = !$image['error'] ? $image['filename'] : "";
        }

        $news_id = $db->insert($core->t_nws, $main_data);

        // inserisco le traduzioni
        foreach ($_POST['translations'] as $lang => $content) {
            $body = str_replace('&lt;img src=', '&lt;img class="img-responsive" src=', sanitize($content['body']));

            $translation_data = array(
                'fk_news_id' => $news_id,
                'lang' => $lang,
                'title' => sanitize($content['title']),
                'slug' => $content['slug'] != '' ? paranoia($content['slug']) : paranoia($content['title']),
                'abstract' => $content['abstract'],
                'body' => $body,
                'active' => isset($content['active']) ? 1 : 0,
                'createdby' => $user->uid,
                'updatedby' => $user->uid,
                'last_updated' => date('Y-m-d H:i:s')
            );

            $db->insert($core->t_nws_t, $translation_data);
        }

        $appsec->writeLog("add [id]=$news_id: SUCCESS", "news");
        $admincp->response(true, getLabel('_ACTION_ADD_SUCCESS'), "index.php?do={$admincp->do}&action=edit&id={$news_id}");
    }

    public function delete($news_id = null)
    {
        global $db, $core, $admincp, $appsec;

        $news_id = !is_null($news_id) ? $news_id : sanitize($_POST['id']);
        $newsData = $this->getNewsData($news_id);

        // elimino l'immagine associata
        if (!empty($newsData['image'])) {
            require_once('files.class.php');
            $files = new Files();
            $files->deleteFile($newsData['image'], 'news');
        }

        // elimino la photogallery 
        require_once(LIB . 'gallery.class.php');
        $gallery = new Gallery();
        $gallery->deleteGallery($core->t_nws, $id);

        // elimino le traduzioni
        $db->delete($core->t_nws_t, "fk_news_id={$news_id}");

        // elimino la news
        $db->delete($core->t_nws, "id={$news_id}");

        // resetto i contatori
        $db->resetCounter($core->t_nws_t);
        $db->resetCounter($core->t_nws);

        $appsec->writeLog("delete [id]=$news_id", "news");
        $admincp->response(true, getLabel('_ACTION_DELETE_SUCCESS'));
    }

    /**
     * Aggiunge/toglie una notizia dall'evidenza
     */
    public function setFeatured()
    {
        global $db, $core, $admincp;

        $id = sanitize($_POST['id']);
        $news = $db->select($core->t_nws, 'R', "id={$id}");
        $featured = $news['featured'] ? 0 : 1;

        $data = array(
            'featured' => $featured
        );

        $db->update($core->t_nws, $data, "id='{$id}'");

        $admincp->response('success', getLabel('_NEWS') . " '{$news['container_title']}' " . ($featured ? getLabel('_FEATURED_ON') : getLabel('_FEATURED_OFF')), null, $featured);
    }

    /**
     * Aggiunge/toglie una notizia dall'homepage
     */
    public function toggleHomepage()
    {
        global $db, $core, $admincp;

        $id = sanitize($_POST['id']);
        $news = $db->select($core->t_nws, 'R', "id={$id}");
        $is_in_homepage = $news['home_page'] ? 0 : 1;

        $data = array(
            'home_page' => $is_in_homepage
        );

        $db->update($core->t_nws, $data, "id='{$id}'");

        $admincp->response('success',  getLabel('_NEWS') . " '{$news['container_title']}' " . ($is_in_homepage ? getLabel('_HOME_PAGE_ON') : getLabel('_HOME_PAGE_OFF')), null, $is_in_homepage);
    }

    /**
     * Carica una notizia avente uno slug specifico (per il loader)
     */
    public function getNewsBySlug($slug)
    {
        global $db, $core, $langs;
        return $db->select($core->t_nws_t, 'S', "slug='{$slug}' AND lang='{$langs->frontend_lang}'", "fk_news_id");
    }

    public function getFrontendNewsByCat($cat, $anno = false, $archivia = false)
    {
        global $db, $core, $langs;
        if(intval($anno) === 0)
            $anno = false;

        $anno = !($anno) ? "" : "AND n.date_published BETWEEN MAKEDATE($anno, 1) AND DATE_SUB(MAKEDATE(" . ($anno + 1) . ", 1), INTERVAL 1 DAY)";
        $archivia = !($archivia) ? "" : "AND n.archivia = 1";
        return $db->select("{$core->t_nws} n JOIN {$core->t_nws_t} t ON t.fk_news_id=n.id", 'A', "(n.date_expire IS NULL OR n.date_expire > NOW()) AND t.active=1 AND t.lang='{$langs->frontend_lang}' AND n.fk_cat_id='{$cat}' {$anno} {$archivia}", "*");
    }

    public function getFrontendNews($id)
    {
        global $db, $core, $langs, $user;

        $active = "t.active=1 AND (n.date_expire IS NULL OR n.date_expire > NOW())";
        if (isset($_GET['preview']) && $_GET['preview'] === "enabled" && $user->is_Admin())
            $active = "1=1 ";

        return $db->select("{$core->t_nws} n JOIN {$core->t_nws_t} t ON t.fk_news_id=n.id", 'R', "{$active} AND t.lang='{$langs->frontend_lang}' AND n.id='{$id}'", "*");
    }

    public function getFeaturedNews()
    {
        global $db, $core, $langs;
        $rows = $db->select("{$core->t_nws} n JOIN {$core->t_nws_t} t ON t.fk_news_id=n.id", 'R', "n.featured=1 AND t.active=1 AND (n.date_expire IS NULL OR n.date_expire > NOW()) AND t.lang='{$langs->frontend_lang}'");
        return $rows;
    }

    public function getHomePageNews()
    {
        global $db, $core, $langs;
        $rows = $db->select("{$core->t_nws} n JOIN {$core->t_nws_t} t ON t.fk_news_id=n.id", 'A', "n.home_page=1 AND t.active=1 AND (n.date_expire IS NULL OR n.date_expire > NOW()) AND t.lang='{$langs->frontend_lang}'");
        return $rows;
    }

}

class NewsLoader extends ContentLoader
{
    public $news_data = null;

    public $controller;

    function  __construct()
    {
        global $core;
        $this->controller = new News();
        $this->type = 'news';
        $this->table_gallery = $core->t_nws;
        $this->cat = 1;
        $this->table_attach = $core->t_nws_t;
    }

    public function setCategory($cat)
    {
    }

    public function setContent($slug)
    {
        $this->id = $this->controller->getNewsBySlug($slug);
        if (empty($this->id))
            return false;
        $this->news_data = $this->controller->getFrontendNews($this->id);
        if (empty($this->news_data) || $this->news_data['fk_cat_id'] != $this->cat)
            return false;
        $this->id_attach = $this->news_data['id'];
        return true;
    }

    // ------------------------

    public function getTitle()
    {
        if (empty($this->news_data)) {
            $cats = $this->controller->getNewsCategories();
            if (isset($_GET['anno']))
                return "{$cats[$this->cat]} {$_GET['anno']}";
            else
                return $cats[$this->cat];
        } 
        else
            return $this->news_data['title'];
    }

    public function getDescription()
    {
        if (empty($this->news_data)) {
            $cats = $this->controller->getNewsCategories();
            if (isset($_GET['anno']))
                return "{$cats[$this->cat]} {$_GET['anno']}";
            else
                return $cats[$this->cat];
        } 
        else {
            $date = date("j M Y", strtotime($this->news_data['date_published']));
            $abstract = substr(mb_convert_encoding(strip_tags(cleanOut($this->news_data['abstract'])), "UTF-8", "HTML-ENTITIES"), 0, 300);
            $body = substr(mb_convert_encoding(strip_tags(cleanOut($this->news_data['body'])), "UTF-8", "HTML-ENTITIES"), 0, 300 - strlen($abstract));

            return "{$date}: {$abstract} {$body}";
        }
    }
    public function getKeyword()
    {
        if (empty($this->news_data)) {
            $cats = $this->controller->getNewsCategories();
            return $cats[$this->cat];
        } 
        else {
            $date = date("j M Y", strtotime($this->news_data['date_published']));
            $abstract = substr(mb_convert_encoding(strip_tags(cleanOut($this->news_data['abstract'])), "UTF-8", "HTML-ENTITIES"), 0, 300);
            $body = substr(mb_convert_encoding(strip_tags(cleanOut($this->news_data['body'])), "UTF-8", "HTML-ENTITIES"), 0, 300 - strlen($abstract));

            return "{$date}: {$abstract} {$body}";
        }
    }

    public function getImage()
    {
        if (empty($this->news_data)) {
            return null;
        } 
        else {
            if (!empty($this->news_data['image']) && file_exists(UPLOADPATH . "news/" . $this->news_data['image']))
                return UPLOADURL . "news/" . $this->news_data['image'];
            else
                return UPLOADURL . "default_img/news_img.jpg";
        }
    }
}
