<?php
include "autoLoad.php";
$url=$_SERVER['REQUEST_URI'];

// classFactory ::makeObject(new rout($url),'parsurl');
$urlArray=classFactory ::makeObject( 'rout','parsurl',$url)->getUrlArray();
// $rout->parsurl();
// $urlArray=$rout->getUrlArray();




if(count($urlArray)==3 && $urlArray[2]==''){
    // var_dump("jj");
    $loadFile=classFactory ::makeObject('loadFile','loadFile','home');
    
    // $loadFile->loadFile('home');
}
if(count($urlArray)>=3 && $urlArray[2]!=''){
    // $loadFile->loadFile($urlArray[2]);
    $loadFile=classFactory ::makeObject( 'loadFile','loadFile',$urlArray[2]);
    
}
 include "foter.php";   
 ?>

 
 
 
