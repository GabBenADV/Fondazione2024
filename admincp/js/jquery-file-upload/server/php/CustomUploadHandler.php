<?php
error_reporting(E_ALL | E_STRICT);
require('UploadHandler.php');

class CustomUploadHandler extends UploadHandler {

    protected function initialize() {
        $this->db = new mysqli(
            $this->options['db_host'],
            $this->options['db_user'],
            $this->options['db_pass'],
            $this->options['db_name']
        );

        parent::initialize();
        $this->db->close();
    }

    protected function handle_form_data($file, $index) {
        $file->title = @$_REQUEST['title'][$index];
        $file->description = @$_REQUEST['description'][$index];
    }

    protected function handle_file_upload($uploaded_file, $name, $size, $type, $error, $index = null, $content_range = null){
        //preg_match('/&amp;quot;(.*?)&amp;quot;/', $name, $name);
        $file = parent::handle_file_upload(
            $uploaded_file, $name, $size, $type, $error, $index, $content_range
        );
        if (empty($file->error)) {
            // Get the last sorting number
            $sql = "SELECT MAX(sorting) FROM {$this->options['db_table']} WHERE fk_table_id=? AND fk_record_id=?";
            $query = $this->db->prepare($sql);
            $query->bind_param('si', $this->options['subsection'], $this->options['subsection_id']);
            $query->execute();
            $query->bind_result($sorting);
            
            while ($query->fetch()) {
                $sorting = $sorting;
            }

            $sorting += 1;

            $sql = 'INSERT INTO `'.$this->options['db_table']
                .'` (`name`, `size`, `type`, `title`, `description`, `sorting`, `fk_table_id`,`fk_record_id`)'
                .' VALUES (?, ?, ?, ?, ?, ?, ?, ?)';
            $query = $this->db->prepare($sql);
            $query->bind_param(
                'sisssisi',
                $file->name,
                $file->size,
                $file->type,
                $file->title,
                $file->description,
                $sorting,
                $this->options['subsection'],
                $this->options['subsection_id']
            );
            $query->execute();
            $file->id = $this->db->insert_id;
            $file->deleteUrl .= '&id='. $file->id;
        }
        return $file;
    }

    protected function get_file_objects($iteration_method='get_file_object')
    {
        $sql = "SELECT name FROM {$this->options['db_table']} WHERE fk_table_id=? AND fk_record_id=? ORDER BY sorting";
        $query = $this->db->prepare($sql);
        $query->bind_param(
            'si',
            $this->options['subsection'],
            $this->options['subsection_id']
        );
        $query->execute();
        $query->bind_result(
                $name
        );

        $files = array();
        while ($query->fetch()) {
        
            $files[] = $name;
        }

        return array_values(array_filter(array_map(
                array($this, $iteration_method), $files
            )
        ));
    }

    protected function set_additional_file_properties($file) {
        parent::set_additional_file_properties($file);

        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $sql = 'SELECT `id`, `type`, `title`, `description` FROM `'
                .$this->options['db_table'].'` WHERE `name`=?';
            $query = $this->db->prepare($sql);
            $query->bind_param('s', $file->name);
            $query->execute();
            $query->bind_result(
                $id,
                $type,
                $title,
                $description
            );
            if ($query->fetch()) {
            
                $file->id = $id;
                $file->type = $type;
                $file->title = $title;
                $file->description = $description;
                $file->deleteUrl .= '&id='. $file->id;
            }
        }
    }

    private function get_file_id() {
        return isset($_REQUEST['id']) ? basename(stripslashes($_REQUEST['id'])) : null;
    }

    public function delete($print_response = true) {
        # questo blocco elimina il file fisico solo se è l'ultimo riferimento nel db
        $id = $this->get_file_id();

        $sql = 'SELECT `name` FROM `'
            .$this->options['db_table'].'` WHERE `id`=? LIMIT 1';
        $query = $this->db->prepare($sql);
        $query->bind_param('i', $id);
        $query->execute();
        $query->bind_result(
                $name
        );
        if ($query->fetch()) {
        
            $file_name = $name;
        } else {
            return $this->generate_response("Errore", $print_response);
        }
        $query->free_result();


        $sql = 'SELECT COUNT(`id`) AS `num` FROM `'
                .$this->options['db_table'].'` WHERE `name`=?';
        $query = $this->db->prepare($sql);
        $query->bind_param('s', $file_name);
        $query->execute();
        $query->bind_result(
                $num
        );
        if ($query->fetch()) {
        
            $num = $num;
            $query->free_result();
        } else {
            return $this->generate_response("Errore", $print_response);
        }

        // Se ho più di un riferimento, rimuovo solamente il puntamento
        if($num > 1)
        {
            $sql = 'DELETE FROM `'
                    .$this->options['db_table'].'` WHERE `id`=?';
            $query = $this->db->prepare($sql);
            $query->bind_param('i', $id);
            $query->execute();

            $response[$file_name] = true;
        } else {
            $response = parent::delete(false);
            foreach ($response as $name => $deleted)
            {
                if ($deleted)
                {
                    $sql = 'DELETE FROM `'
                            .$this->options['db_table'].'` WHERE `name`=?';
                    $query = $this->db->prepare($sql);
                    $query->bind_param('s', $name);
                    $query->execute();
                }
            }
        }

        return $this->generate_response($response, $print_response);

        /*
        $response = parent::delete(false);
        foreach ($response as $name => $deleted) {
            if ($deleted) {
                $sql = 'DELETE FROM `'
                    .$this->options['db_table'].'` WHERE `name`=?';
                $query = $this->db->prepare($sql);
                $query->bind_param('s', $name);
                $query->execute();
            }
        }
        return $this->generate_response($response, $print_response);
        */
    }

}

?>