<?php
class autoLoad{
    public static function autoLoad($class){
        // var_dump($class);
    $className=$class.".php";
    if($class=='classFactory'){
        $className="factory/$class.php";
    }
    // if($class=='intFactory'||$class=='intEmpty'||$class=='intMainD'){
    //     $className="factory/interFace/$class.php";
    
    // }
   
if($class=="mainDb"||$class=="product"||$class=="category"||$class=="user"||$class=="foter"||$class=="model"){
$className="model/".$className;
}
if(file_exists($className)){
    include "$className";
}
else{
    die("class** $class **notfound!!!!");
}


}

}
spl_autoLoad_register(['autoload','autoLoad']);
?>