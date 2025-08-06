<?php
$id = $GLOBALS['urlArray'][3];
$singleUser = classFactory::makeObject('user')->find()->where("id" , $id , '=')->get();
?>
<?php
while ($user=$singleUser->fetch_assoc()){
  
?>
<div style="width:100%;height:100px">
   <div style="width: 100px;;height:40px;background-color:rgb(155, 113, 127);float:left;"><?php echo $user['name'] ?></div>
   <div style="width: 100px;;height:40px;background-color:rgb(210, 131, 156);float:left;"><?php echo $user['family'] ?></div>
   <div style="width: 100px;;height:40px;background-color:rgb(210, 131, 156);float:left;"><?php echo $user['phone'] ?></div>
   <div style="width: 100px;;height:40px;background-color:rgb(210, 131, 156);float:left;"><?php echo $user['age'] ?></div>
   <div style="width: 100px;;height:40px;background-color:rgb(210, 131, 156);float:left;"><?php echo $user['username'] ?></div>
   <div style="width: 100px;;height:40px;background-color:rgb(210, 131, 156);float:left;"><?php echo $user['password'] ?></div>
<?php
}
?>