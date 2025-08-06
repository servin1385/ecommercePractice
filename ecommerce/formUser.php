<?php
include "home.php";
?>
<!DOCTYPE html>
<html>
    <head></head>
    <body>
        <form  action="getFormUser.php" method="post">
        <label for="name">Name:</label>
        <input type="text" name="name" required>
        <label for="name">Family:</label>

        <input type="text" name="family" required>
        <label for="name">Phone:</label>

        <input type="text" name="phone" required>
        <label for="name">Age:</label>

        <input type="text" name="age" required>
        <label for="name">UserName:</label>

        <input type="text" name="username" required>
        <label for="name">Password:</label>

        <input type="text" name="password" required>

        <button type="submit">save</button>


        </form>
    </body>
</html>
