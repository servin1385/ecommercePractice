<?php 
 include "home.php"; 
?>
<!DOCTYPE html>
<html>
    <head></haed>
    <body>
        
        <form action="getFormCategory" method="post">
        <label for="name">Name:</label>
            <input type="text" name="name">
        <label for="name">Title:</label>
            <input type="text" name="title">
            <button type="submit">create</button>
        
        </form>
    </body>
    </html>
   $result = classFactory::makeObject('product')->all(['*'])->limit($limit)->offset($offset)->get();
        $category = classFactory::makeObject('category')->find($product['categoryid'])->where('id' , $product['categoryid'] , '=')->get()->fetch_assoc();
