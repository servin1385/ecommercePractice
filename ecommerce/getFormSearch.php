<?php
// $proConn=new product();
// $objectFactory=new classFactory;
$result=classFactory::makeObject('product')->search($_POST);
while($rows=$result->fetch_assoc()){
    ?>
    <div style="width: 100px;height:50px;background-color:pink;float:left"><?php echo $rows['name'] ?></div>
    <div style="width: 100px;height:50px;background-color:pink;float:left"><?php echo $rows['price'] ?></div>
    <?php
}
?>