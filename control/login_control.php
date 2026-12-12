<?php
include "../model/db.php";

session_start();

if (isset($_POST["login"])) {
    if (empty($_POST["email"])) {
        echo "email can ot be empty";
    } elseif (empty($_POST["password"])) {
        echo "password can ot be empty";
    } else {
$mydb=new mydb();
$conobj=$mydb->openConn();

$result= $mydb->checkLogin($conobj,"user",$_POST["email"], $_POST["password"]);
if($result===true)
    {
        $_SESSION["email"]=$_POST["email"];
        header ("Location: ../view/profile.php");
    }
    else{
        echo "user does not exist";
    }
$mydb->closeConn($conobj);


    }

}





?>