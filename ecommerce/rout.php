<?php
class rout {
    // private $url;
    private static $urlArray;
    // function __construct($url){
    //     $this->url=$url;
    // }
    public function parsurl($url){
        self::$urlArray=explode('/',$url);
        return $this;
    }
    public function getUrlArray(){
        return self::$urlArray;
    }
}
?>