<?php

include "../model/db.php";
session_start();

$id = $name = $email = $phone = $gender = $department = $filename = "";
$mydb = new mydb();
$conobj = $mydb->openConn();
$result = $mydb->getUserByEmail($conobj, "user", $_SESSION["email"]);
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $id = $row["id"];
        $name = $row["name"];
        $email = $row["email"];
        $phone = $row["phone"];
        $gender = $row["gender"];
        $department = $row["department"];
        $filename = $row["filename"];

    }
} else {
    echo "no result found";
}

if (isset($_POST["update"])) {

    $mydb = new mydb();
    $conobj = $mydb->openConn();

    if (empty($_FILES["myfile"]["name"])) {
        $newfilename = $filename;
    } else {
        $newfilename = "../uploads/" . time() . $_FILES["myfile"]["name"];
        move_uploaded_file($_FILES["myfile"]["tmp_name"], $newfilename);
    }
    $result = $mydb->updateUserByID(
        $conobj,
        "user",
        $_POST["name"],
        $_POST["email"],
        $_POST["phone"],
        $_POST["gender"],
        $_POST["department"],
        $newfilename,
        $id
    );
    if ($result) {
        header("Location: ../view/viewaccount.php");
    } else {
        echo "not updated" . $conobj->error;
    }

}


?>