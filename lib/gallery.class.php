<?php

/**
 * dropzonejs Class
 * Fornisce i controlli lato server per Dropzone.js (http://www.dropzonejs.com/)
 * Un po' di documentazione è qui: https://github.com/enyo/dropzone/wiki/FAQ
 * Supporta: dropzone-3.10.2
 *
 * 2015-09-07: Cristiano
 */

if (!defined("_VALID_PHP"))
    die('Direct access to this location is not allowed.');

class Gallery
{
    private $path = 'gallery/';

    function __construct($section = '')
    {
        if ($section != '') {
            $this->path .= $section . '/';
        }
    }

    function reorder($subset, $subset_id, $order)
    {
        global $db, $core;
        $order = str_replace('&amp;', '&', $order);
        parse_str($order, $order);
        $order = $order['file'];

        $i = 1;
        foreach ($order as $value) {
            $db->update($core->t_pht, array('sorting' => $i++), "fk_table_id='{$subset}' AND fk_record_id={$subset_id} AND id={$value}");
        }
    }

    function updateDescription($id, $text)
    {
        global $db, $core;
        $db->update($core->t_pht, array('description' => $text), "id=$id");
    }

    function view($model, $max_size, $max_width, $max_height)
    {
        require(ADMINVIEWSPATH . 'gallery/gallery.view.php');
    }

    function deleteGallery($subset, $subset_id)
    {

        global $admincp, $db, $core;

        $gallery = $db->select($core->t_pht, 'A', "fk_table_id='{$subset}' AND fk_record_id='{$subset_id}'");

        if (is_array($gallery)) {
            foreach ($gallery as $g) {

                //Cancello i file
                if (file_exists(UPLOADPATH . $this->path . $g['name'])) {
                    //Immagine in alta risoluzione
                    unlink(UPLOADPATH . $this->path . 'hr/' . $g['name']);

                    //Immagine per il thumbnail
                    unlink(UPLOADPATH . $this->path . 'thumbnail/' . $g['name']);

                    //Immagine generica
                    unlink(UPLOADPATH . $this->path . $g['name']);
                }

                //Cancello il record
                $db->delete($core->t_pht, "id={$g['id']}");
            }
        }

        $db->resetCounter($core->t_pht);

        return true;
    }
}
