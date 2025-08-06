<?php
$id = $GLOBALS['urlArray'][3];
$singleCategory = classFactory::makeObject('category')->find()->where("id" , $id , '=')->get();
?>
<?php
while ($category=$singleCategory->fetch_assoc()){
  
?>
<div style="width:100%;height:100px">
   <div style="width: 100px;;height:40px;background-color:rgb(155, 113, 127);float:left;"><?php echo $category['name'] ?></div>
   <div style="width: 100px;;height:40px;background-color:rgb(210, 131, 156);float:left;"><?php echo $category['title'] ?></div>
<?php
}
?>