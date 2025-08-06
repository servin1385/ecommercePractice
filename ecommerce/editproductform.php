
<?php
$urlArray=explode('/',$_SERVER["REQUEST_URI"]);
$productId=$urlArray[3];
// $proConn=new product();
// $proSelectQuery=$proConn->find($productId);
$proSelectQuery=classFactory::makeObject( 'product')->find($productId)->get();
$product=$proSelectQuery->fetch_assoc();
?>
<!DOCTYPE html>
<html>
    <head></head>
    <body>
        <form action="/ecommerce/updateProduct/<?php echo $GLOBALS["urlArray"][3]; ?>"" method="post">
            <input type="text" name="name" value="<?=$product['name'];?>">
            <input type="text" name="price" value="<?=$product['price'];?>">
            
            <select name="categoryid">
                <?php
                // $catConn = new category();
                // $result=$catConn->all();
                $result=classFactory::makeObject('category')->all()->get();
                while($category=$result->fetch_assoc()){
                    ?>
                    <option value="<?php echo $category['id'];?>" <?php if($category['id']==$product['categoryid']){echo "selected";} ?>><?php echo $category['title'];?></option>
                    <?php
                }
                ?>
                
            </select>
            
            <button type="submit">save</button>
        </form>
         </body>
     </html>
