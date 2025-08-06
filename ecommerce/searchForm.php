<?php
include "home.php";
?>
<!DOCTYPE html>
<html>
    <head></head>
    <body>
        <form action="/ecommerce/getFormSearch" method="POST">
        <label for="name">Name:</label>
            <input type="text" name="name">
            <button type="submit">search</button>
</form>
</body>
</html>