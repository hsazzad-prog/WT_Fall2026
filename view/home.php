<?php
echo "<h2>hello PHP</h2>";

setcookie("user","1",time()+3600);

if(isset($_COOKIE["user"]))
    {
        echo "Welcome Back";
    }
    else{
        echo "welcome new user";
    }
?>

<html>
<head>
    <title>Home Page</title>
</head>
<body>
<?php
echo "<h2>hello PHP</h2>";
?>

    <h1> MY Home Page </h1>
<img src="../images/abc.avif" width="100px">
</body>
</html>
<?php
echo "<h2>hello PHP</h2>";
?>
