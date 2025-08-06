<?php
// var_dump($resultInser);
include "home.php";
?>
<!DOCTYPE html>
<html>
    <head></head>
    <body>
        <form action="getFormProduct" method="post">
            <label for="name">Name:</label>
            <input type="text" name="name" >
            <label for="name">Price:</label>
            <input type="text" name="price" >
            <?php
            $resultInser=classFactory::makeObject('category')->all(['*'])->from()->get();
            ?>
            <select name="categoryid"> 
                <?php
            while($row=$resultInser->fetch_assoc()){
            ?>
    <option value="<?php echo $row['id'];?>"> <?php echo $row['title'];?> </option>
    <?php
        }
    ?>
        </select>
        <button type="submit">save</button>
    </form>
    </body>
</html>
