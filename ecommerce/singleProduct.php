<?php
$id = $GLOBALS['urlArray'][3];
$singleProduct = classFactory::makeObject('product')->find()->where("id" , $id , '=')->get();
// var_dump($singleProduct);
// $result = $singleProduct->fetch_assoc();
// var_dump($result);
?>
<?php
while ($product=$singleProduct->fetch_assoc()){
   $catId=$product['categoryid'];
   $resultName=classFactory::makeObject('category')->find()->where('id' , $catId , '=')->get();
    $category=$resultName->fetch_assoc();
?>
<div style="width:100%;height:100px">
   <div style="width: 100px;;height:40px;background-color:rgb(155, 113, 127);float:left;"><?php echo $product['name'] ?></div>
   <div style="width: 100px;;height:40px;background-color: rgb(161, 82, 107);float:left;"><?php echo $product['price'] ?></div>
   <div style="width: 100px;;height:40px;background-color:rgb(210, 131, 156);float:left;"><?php echo $category['title'] ?></div>
<?php
}
?>