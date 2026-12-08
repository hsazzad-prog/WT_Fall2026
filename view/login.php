<?php include "../control/login_control.php" ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Form</title>
</head>
<body>

    <h1>Student Login Form</h1>

    <form action="" method="post" >

            <label for="email">Email:</label>
            <input type="email" id="email" name="email">
           
            <br><br>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password">
         
            <br><br>
        
        <input type="submit" name="login" value="Login">
        <input type="reset" value="Clear Form">

    </form>

</body>
</html>