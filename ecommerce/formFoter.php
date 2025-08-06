<?php
include "home.php";
$fotConn=classFactory::makeObject('foter')->all()->get();
$row=$fotConn->fetch_assoc();
?>
<DOCTYPE html>
    <html>
        <head></head>
        <body>
            <form action="getFormFoter" method="post">
        <label for="name">Name:</label>
                <input type="text" name="name" value="<?php if($row){echo $row['name'];}?>">
        <label for="name">Phone:</label>

                <input type="text" name="phone" value="<?php if($row){echo$row['phone'];}?>">
        <label for="name">Description:</label>

                <input type="text" name="copyright" value="<?php if($row){echo$row['copyright'];}?>">

                <button type="submit">eu</button>
</form>
</body>
</html>
