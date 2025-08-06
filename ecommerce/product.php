<?php

include "home.php";
?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Document</title>
   </head>
   <body>
      <form action="http://localhost/ecommerce/getLimit/page/1" method="post">
            <input type="int" name="from" placeholder="from"> 
            <input type="int" name="to" placeholder="to">
         <button>save</button>
      </form>
   </body>
   </html>
   <?php
// $proConn = new product();
// $result=$proConn->all();
// $result=classFactory::makeObject('product')->all(['*'])->with('category' , ['id' , 'title'])->pagenet(5)->get();**1
// $result=classFactory::makeObject('product')->all(['*'])->category(['title'=>['categoryid' , 'id']])->pagenet(5)->get()**2;
$result=classFactory::makeObject('product')->all(['*'])->with('category')->pagenet(5)->get();
?>
<?php
while ($product=$result->fetch_assoc()){
   // var_dump($product)
   $catId=$product['categoryid'];
   // $resultName=classFactory::makeObject('category')->find()->where('id' , $catId , '=')->get();
   //  $category=$resultName->fetch_assoc();
?>
<div style="width:100%;height:100px">
   <div style="width: 100px;;height:40px;background-color:rgb(155, 113, 127);float:left;"><?php echo $product['name'] ?></div>
   <div style="width: 100px;;height:40px;background-color: rgb(161, 82, 107);float:left;"><?php echo $product['price'] ?></div>
   <div style="width: 100px;;height:40px;background-color:rgb(210, 131, 156);float:left;"><?php echo $product['categoryid'] ?></div>
   <div style="width: 100px;;height:40px;background-color:rgb(210, 131, 156);float:left;"><?php echo $product['categorytitle'] ?></div>
   <a href="http://localhost/ecommerce/editproductform/<?php echo $product['id']; ?>">
<div style="width:20px;height:2px;background-color:rgb(203, 102, 131);float:left;margin-left:10px;padding:20px;border-radius:10px;">eddit </div>
</a>
   <a href="http://localhost/ecommerce/deleteProduct/<?php echo $product['id']; ?>">
<div style="width:20px;height:2px;background-color:rgb(203, 102, 131);float:left;margin-left:10px;padding:20px;border-radius:10px;">delete</div>
</a>
<a href="http://localhost/ecommerce/singleProduct/<?php echo $product['id']; ?>">
<div style="width:20px;height:2px;background-color:rgb(203, 102, 131);float:left;margin-left:10px;padding:20px;border-radius:10px;">show</div>
</a>
</div>
<?php
}
?>
<?php
   $page = classFactory::makeObject('product')->all(['*'])->from()->get();
   $rows = $page->num_rows;
   $pages = ceil($rows/5);
   for($j=1;$j<=$pages;$j++){

      ?>
   <a href="http://localhost/ecommerce/product/page/<?php echo $j; ?>"> <?php echo "page".$j; ?> </a>
   <?php
   }
?>