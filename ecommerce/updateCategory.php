<?php
include "home.php";
// $catConn=new category();
// $url=$_SERVER["REQUEST_URI"];
// $urlArray=explode('/',$url);
$id=$GLOBALS['urlArray'][3];
classFactory::makeObject('category')->update($_POST)->where("id" , $id ,'=')->get();
// $resultcat=$catConn->update($_POST);
?>
