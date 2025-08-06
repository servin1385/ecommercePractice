<?php

$id=$GLOBALS['urlArray'][3];
// $userConn=new user();
// $result=$userConn->delete($user);
$result=classFactory::makeObject('user')->delete()->where("id" , $id , '=')->get();
if($result){
    echo "it is deleted!";
}
?>