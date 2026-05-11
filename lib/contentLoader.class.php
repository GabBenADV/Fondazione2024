<?php 
    
    /** 
     * Classe astratta per caricare i contenuti, ogni contenuto deve estenderla affinchè funzioni il frontend
     * 
    */
    abstract class ContentLoader{
        
        public $type;
        public $cat = null;
        public $id = null;
        public $controller;
        public $table_attach = null;
        public $id_attach = null;
        public $table_gallery = null;

        /**
         * Seleziona la categoria/sottocategoria della classe
         */
        abstract public function setCategory($cat);

        /**
         * Seleziona il contenuto diretto da aprire, da settare attraverso lo slug
         * 
         * @return true se è corretto, false altrimenti 
         */
        abstract public function setContent($slug);
        
        /**
         * Restituisce i dati per i meta
         */
        abstract public function getTitle();
        abstract public function getDescription();
        abstract public function getKeyword();
        abstract public function getImage();
        #abstract public function getNext();
        #abstract public function getPrev();
    }
?>