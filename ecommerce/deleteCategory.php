<?php
$url=$_SERVER['REQUEST_URI'];
 $urlArray=explode('/',$url);
$categoryId=$urlArray[3];
// $catConn=new categoryId();
// $result=$catConn->delete($categoryId);
$result=classFactory::makeObject('category')->delete()->where("id" , $categoryId , '=')->get();
if($result){
    echo "it is deleted!";
}
?>