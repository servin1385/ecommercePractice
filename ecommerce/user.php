<?php
include "home.php";
?>
<?php

// $userConn=new user();
// $result = $userConn->all();
$result=classFactory::makeObject('user')->all()->get();
?>
<div style="width:100%;height:100px;">
<?php
while($row=$result->fetch_assoc()){
    ?>
    <div style="width:100%;height:200px;">
    <div style="width:10%;height:10px;background-color:rgb(146, 101, 134);float:left;margin-left:5px;margin-top:10px;padding:20px;"><?= $row['name']?></div>
    <div style="width:10%;height:10px;background-color:rgb(199, 133, 182);float:left;margin-left:5px;margin-top:10px;padding:20px;"><?= $row['family']?></div>
     <div style="width:10%;height:10px;background-color:rgb(146, 101, 134);float:left;margin-left:5px;margin-top:10px;padding:20px;"><?= $row['age']?></div>
    <div style="width:10%;height:10px;background-color:rgb(199, 133, 182);float:left;margin-left:5px;margin-top:10px;padding:20px;"><?= $row['phone']?></div>
    <div style="width:10%;height:10px;background-color:rgb(146, 101, 134);float:left;margin-left:5px;margin-top:10px;padding:20px;"><?= $row['username']?></div>
    <div style="width:10%;height:10px;background-color:rgb(199, 133, 182);float:left;margin-left:5px;margin-top:10px;padding:20px;"><?= $row['password']?></div> 
    
        <a href="http://localhost/ecommerce/edituserform/<?php echo $row['id']; ?>">
        <div style="width:5%;height:10px;background-color:rgb(167, 102, 135);float:left;margin-left:10px;margin-top:10px;padding:20px;">ویرایش</div>
</a>
        <a href="http://localhost/ecommerce/deleteUser/<?php echo $row['id']; ?>">
        <div style="width:5%;height:10px;background-color:rgb(167, 102, 135);float:left;margin-left:10px;margin-top:10px;padding:20px;">حذف</div>
</a>
        <a href="http://localhost/ecommerce/singleUser/<?php echo $row['id']; ?>">
        <div style="width:5%;height:10px;background-color:rgb(167, 102, 135);float:left;margin-left:10px;margin-top:10px;padding:20px;">نمایش</div>
</a>
<?php
}
?>
</div>