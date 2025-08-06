<?php
class classFactory {
    public static function makeObject(string $className,$callable=false,$input=false){
        $obj= new $className;
        if($input){
        return   $obj->$callable($input);
        }
        if($callable){
        return  $obj->$callable();
    }
    return $obj;
}
    // public static function makeObject(string $className){
    //     // var_dump($className);
    // return new $className;
    // }
}
