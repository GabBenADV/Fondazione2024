<?php

if (!defined("_VALID_PHP"))
    die('Direct access to this location is not allowed.');

class Files
{
    private $upload_directory = UPLOADPATH;

    /**
     * Funzione che permette l'upload dei file
     *
     * @param file: file da salvare, viene passato come elemento dell' $_FILES
     * @param folder: cartella dove salvare il file
     * @param filename: nome del file da sovrascrivere nullo nel caso di creazione di un nuovo file (OPZIONALE)
     * @param is_img: indica che il file da salvare è un'immagine e sfrutto la funzione adhoc (OPZIONALE)
     * @param width: lunghezza dell'immagine ritagliata (OPZIONALE)
     * @param height: altezza dell'immagine ritagliata (OPZIONALE)
     * @param mother_folder: cartella in cui c'è la folder, di default è UPLOADPATH (OPTIONAL)
     *
     */
    public function uploadFile($file, $folder, $filename = null, $is_img = false, $width = null, $height = null, $mother_folder = null)
    {
        ini_set('memory_limit', '-1');
        $error = false;
        $extension = '';
        if (empty($file)) {
            $error = "Errore nel salvataggio del file";
            return array('error' => $error, 'filename' => $filename . '.' . $extension);
        }
        if (!$is_img) {
            $path = empty($mother_folder) ? $this->upload_directory . $folder . "/" : $mother_folder . $folder . "/";
            $info = pathinfo($file['name']);
            $extension = $info['extension'] === 'jpg' ? 'jpeg' : $info['extension'];
            $filename = !empty($filename) ? $this->getNewName($path, $this->getFileNameData('name', $filename)) : uniqid();
            $this->deleteFile($filename . ".{$extension}", $folder, $mother_folder);
            if (move_uploaded_file($file['tmp_name'], $path . $filename . ".{$extension}") === false)
                $error = "Errore nel salvataggio del file";

            return array(
                'error' => $error,
                'filename' => $filename . '.' . $extension,
                'originalname' => $file['name'],
                'type' => $file['type'],
                'size' => $file['size']
            );
        } else {
            return $this->saveImg($file, 'file', $folder, $filename, $width, $height, $mother_folder);
        }
    }

    /**
     * Funzione che salva un immagine
     *
     * @param value: valore da salvare
     * @param type: tipo di valore passato:
     *      'base64' => il dato viene passato come base64
     *      'file' => il dato viene passato direttamente come file
     *      'blob' => blob data of image
     * @param folder: cartella in cui salvare
     * @param namefile: può essere inserito un filename su sui salvare (OPZIONALE)
     * @param resize_width: larghezza file ridimensionato (OPZIONALE)
     * @param resize_height: altezza file ridimensionato (OPZIONALE)
     * @param mother_folder: cartella in cui c'è la folder, di default è UPLOADPATH (OPTIONAL)
     *
     */
    public function saveImg($value, $type, $folder, $namefile = null, $resize_width = null, $resize_height = null, $mother_folder = null)
    {

        ini_set('memory_limit', '-1');
        $error = false;
        $extension = '';
        $path = is_null($mother_folder) ? $this->upload_directory . $folder . "/" : $mother_folder . $folder . "/";

        switch ($type) {
            case 'base64':
                if (!empty($namefile)) {
                    $temp_name = $this->getFileNameData('name', $namefile);
                    $filename = $this->getNewName($path, $temp_name);
                } else {
                    $error = "Nome inesistente";
                    break;
                }
                if (preg_match('/^data:image\/(\w+);base64,/', $value, $extension)) {
                    $data = substr($value, strpos($value, ',') + 1);
                    $extension = strtolower($extension[1]) === 'jpg' ? 'jpeg' : strtolower($extension[1]);
                    if (!in_array($extension, array('jpg', 'jpeg', 'gif', 'png'))) {
                        $error = "Estensione errata";
                        break;
                    }
                    $data = base64_decode($data);
                    if ($data === false) {
                        $error = "Immagine vuota";
                        break;
                    }
                    if (file_put_contents($path . $filename . ".{$extension}", $data) === false)
                        $error = "Errore nel salvataggio dell'immagine";
                    break;
                } else
                    $error = "Formato non valido";
                break;
            case 'file':
                $temp_name = $this->getFileNameData('name', !empty($namefile) ? $namefile : $value['name']);
                $filename = $this->getNewName($path, $temp_name);

                $return = $this->uploadFile($value, $folder, $filename, false, null, null, $mother_folder);
                $error = $return['error'];
                $filename = $this->getFileNameData('name', $return['filename']);
                $extension = $this->getFileNameData('ext', $return['filename']);
                break;
        }
        if (!empty($resize_width) && !empty($resize_height) && $error === false) {
            $image = $this->resize_image($path . $filename . ".{$extension}", $resize_width, $resize_height, $extension);
            call_user_func('image' . $extension, $image, $path . $filename . ".{$extension}");
        }
        return array('error' => $error, 'filename' => $filename . '.' . $extension);
    }

    /**
     * Elimina il file specificato
     *
     * @param file: file da eliminare
     * @param folder: cartella in cui è contenuto il file
     * @param mother_folder: cartella in cui c'è la folder, di default è UPLOADPATH (OPTIONAL)
     */
    public function deleteFile($file, $folder, $mother_folder = null)
    {
        $path = is_null($mother_folder) ? $this->upload_directory . $folder . "/" : $mother_folder . $folder . "/";
        if (file_exists($path . $file)) {
            unlink($path . $file);
            return true;
        } else {
            return false;
        }
    }

    /**
     * Ridimensiona un immagine
     *
     * @param file, il path del file da ridimensionare
     * @param w, larghezza della nuova dimensione
     * @param h, altezza della nuova dimensione
     * @param type, tipo del file=> 'jpeg', 'png', 'gif'
     */
    public function resize_image($file, $w, $h, $type)
    {

        list($width, $height) = getimagesize($file);
        $src = call_user_func('imagecreatefrom' . $type, $file);
        $dst = imagecreatetruecolor($w, $h);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $w, $h, $width, $height);
        return $dst;
    }

    /**
     * Ritorna in base a type nome o estensione del file
     *
     * @param type: 'ext'> estensione, 'name'> nome del file
     */
    public function getFileNameData($type, $filename)
    {

        $out = explode('.', $filename);
        return $out[intval($type === 'ext')];
    }

    public function getNewName($path, $currentFilename)
    {
        $files = array_diff(scandir($path), array('..', '.'));
        $filename = $currentFilename;
        if (!empty($files)) {
            $result = preg_grep('~' . $currentFilename . '~', $files);
            asort($result);

            $search = end($result);

            if (empty($search))
                $filename = $currentFilename;
            else {
                $regex = "/__([a-zA-Z0-9_]*)/";
                preg_match($regex, $search, $matches);
                if (empty($matches))
                    $filename = $currentFilename . '__' . uniqid();
                else {
                    $match = end($matches);
                    $filename = "{$currentFilename}__" . intval($match + 1);
                }
            }
        } else
            $filename = $currentFilename;

        return $filename;
    }
}
