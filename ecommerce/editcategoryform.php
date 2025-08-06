<?php
include "home.php";
?>
<?php
$id=$GLOBALS['urlArray'][3];
$result=classFactory::makeObject('category')->find()->where("id" , $id , '=')->get();
$row=$result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
    <head></head>
    <body>
        <form action="/ecommerce/updateCategory/<?php echo $GLOBALS["urlArray"][3]; ?>" method="post">
            <input type="text" name="name" value="<?php echo $row['name']; ?>">
            <input type="text" name="title" value="<?php echo $row['title']; ?>">
           <button type="submit">save</button>
</form>
</body>
</html>
