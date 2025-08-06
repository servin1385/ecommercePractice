<?php
include "home.php";
// include "model/category.php";
// $catConn=new category();
// $selectresult=$catConn->all();
$selectresult=classFactory::makeObject('category')->all()->get();
while($row=$selectresult->fetch_assoc()){
    ?>
    <div style="width:100%;height:100px">
        <div style="width: 100px;;height:60px;background-color:rgb(140, 55, 83);float:left"><?php echo $row ['name']?></div>
        <div style="width: 100px;;height:60px;background-color:rgb(140, 55, 83);float:left"><?php echo $row ['title']?></div>
    
   <a href="http://localhost/ecommerce/editCategoryform/<?php echo $row['id']; ?>">
<div style="width:20px;height:2px;background-color:rgb(203, 102, 131);float:left;margin-left:10px;padding:20px;border-radius:10px;">eddit </div>
</a>
   <a href="http://localhost/ecommerce/deleteCategory/<?php echo $row['id']; ?>">
<div style="width:20px;height:2px;background-color:rgb(203, 102, 131);float:left;margin-left:10px;padding:20px;border-radius:10px;">delete</div>
</a>
<a href="http://localhost/ecommerce/singleCategory/<?php echo $row['id']; ?>">
<div style="width:20px;height:2px;background-color:rgb(203, 102, 131);float:left;margin-left:10px;padding:20px;border-radius:10px;">show</div>
</a>
</div>
<?php
}
?>