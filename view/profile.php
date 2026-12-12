<?php
session_start();
if(!isset($_SESSION["email"]))
{
    header("Location: ../view/login.php");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile</title>
</head>
<body>

   Hii <?php echo $_SESSION["email"]; ?>

<a href="../view/viewaccount.php">View Account</a>

<a href="../control/logout_control.php"> Log Out</a>


</body>
</html>