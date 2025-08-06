<?php
class loadFile {
    public function loadFile($fileName){
        $fileName=$fileName.".php";
        // var_dump($fileName);
        if(!file_exists($fileName)){
        // var_dump($fileName);
        include "404.php";
    }
    // var_dump($fileName);
    include "$fileName";
   }
}
?>
