<?php
include "autoLoad.php";
// $userConn=new user();
$resultInser = classFactory::makeObject('user')->create($_POST)->get();
if($resultInser){
    echo "saved^.^";
}
// $resut=$userConn->createUser($_POST);
?>