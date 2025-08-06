<?php
// $proConn=new product();
$resultInser=classFactory::makeObject('product')->create($_POST)->get();
// var_dump($resultInser);
// $resultInser=$proConn->creatProduct($_POST);
if($resultInser){
    echo "saved^.^";

}
?>