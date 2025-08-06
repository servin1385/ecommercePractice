<?php
include "home.php";
?>
<?php
$id=$GLOBALS['urlArray'][3];
$result =classFactory::makeObject('user')->find()->where("id" , $id , '=')->get();
$row=$result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
    <head></head>
    <body>
    <form action="/ecommerce/updateUser/<?php echo $GLOBALS["urlArray"][3];?> " method="post">
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
    <input type="text" name="name" value="<?php echo $row['name']; ?>">
    <input type="text" name="family" value="<?php echo $row['family']; ?>">
    <input type="text" name="phone" value="<?php echo $row['phone']; ?>">
    <input type="text" name="age" value="<?php echo $row['age']; ?>">
    <input type="text" name="username" value="<?php echo $row['username']; ?>">
    <input type="text" name="password" value="<?php echo $row['password']; ?>">
    <button type="submit">eddit</button>
</form>
</body>
</html>
