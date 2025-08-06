<?php
$url=$_SERVER['REQUEST_URI'];
 $urlArray=explode('/',$url);
$foter=$urlArray[3];
// $fotConn=classFactory::makeObject('foter')->delete($foter);
$result=classFactory::makeObject('foter','delete',$foter);
?>