<?php
$id=$GLOBALS['urlArray'][3];
// $proConn=new product();
// $result=$proConn->delete($id);
$result=classFactory::makeObject('product')->delete()->where("id" , $id , '=')->get();
?>
