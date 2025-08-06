<?php
// $catConn=new category();
// $resultInsertCat=classFactory::makeObject(new category,'create',$_POST);
$resultInsertCat=classFactory::makeObject('category')->create($_POST)->get();

// var_dump($resultInsertCat);

// $resultInsertCat=$catConn->createCategory($_POST); 
if($resultInsertCat){
    echo "saved^.^";

}

?>