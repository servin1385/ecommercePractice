<?php
include "home.php";
// $proConn=new product();
$id = $GLOBALS['urlArray'][3];
classFactory::makeObject('product')->update($_POST)->where('id' , $id , '=')->get();
// $resultup=$proConn->update($_POST);
?>