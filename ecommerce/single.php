<?php
$urlArray=explode('/',$_SERVER['REQUEST_URI']);
$single=$urlArray[3];

// $proConn=new product();
// $result=$proConn->find($single);
$result=classFactory::makeObject('product','find',$single);


$row=$result->fetch_assoc();

?>
<div style="width:100%;height:100px;">
<div style="width: 100px;;height:40px;background-color:rgb(203, 102, 131);float:left;"><?php echo $row['name'] ?></div>
   <div style="width: 100px;;height:40px;background-color:rgb(203, 102, 131);float:left;"><?php echo $row['price'] ?></div>
</div>


 

   