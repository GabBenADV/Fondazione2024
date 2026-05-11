<?php
# Copyright 2012 John Post - StarfixIT
# NOTE: Requires PHP version 5.3 or later with Memcache module
class Cache
{

    private $host = 'localhost';
    private $port = '11211';
    private $memcache;
    private $lifetime;

    function __construct($lifetime = 900)
    {
        if (!class_exists("Memcached")) {
            return;
        }

        $this->memcache = new Memcached();
        $this->memcache->addServer($this->host, $this->port);
        

        $this->lifetime = $lifetime;
    }

    public function setCache($name, $data, $lifetime = false)
    {
        $lifetime = $lifetime === false ? $this->lifetime : $this->lifetime;
        if ($this->memcache) {
            $this->memcache->set($name, $data, time() + $lifetime);
        }
    }

    public function getCache($name)
    {
        if ($this->memcache) {

            $result = $this->memcache->get($name);
            if ($result !== false) {
                return $result;
            }
            return false;
        }else{
            return false;
        }
    }

    public function delete($name)
    {
        if ($this->memcache) {

            $this->memcache->delete($name);
        }
    }

    private function makeNameOk($name)
    {
        return preg_replace('/[^A-Za-z0-9_]/', "", $name);
    }
}
