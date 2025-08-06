<?php
$id = $GLOBALS['urlArray'][3];
classFactory::makeObject('user')->update($_POST)->where("id" , $id , '=')->get();
// $resultuse=$userConn->update($_POST);
?>