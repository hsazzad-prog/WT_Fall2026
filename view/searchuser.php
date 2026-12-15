<?php
include "../control/searchuser_control.php";
?>

<html>

<head>

    <link rel="stylesheet" type="text/css" href="../css/mystyle.css">
</head>

<body>


    <input type="text" name="searchkey" id="searchkey" onkeyup="loaddata()">



    <p id="id"></p>

    <p id="name"></p>
    <p id="email"></p>
    <p id="phone"></p>
    <p id="gender"></p>
    <p id="department"></p>
    <div id="filename"></div>
    <script src="../js/myjs.js"></script>

</body>

</html>