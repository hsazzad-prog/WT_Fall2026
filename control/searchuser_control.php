<?php

include "../model/db.php";

if (isset($_GET["searchkey"])) {
    $mydb = new mydb();
    $conobj = $mydb->openConn();
    $result = $mydb->searchUserByName($conobj, "user", $_GET["searchkey"]);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo json_encode($row);
            // echo "<span class='red'>id: ".$row["id"]."</span><br>";
            // echo "name: ".$row["name"]."<br>";
            // echo "email: ".$row["email"]."<br>";
            // echo "phone: ".$row["phone"]."<br>";
            // echo "gender: ".$row["gender"]."<br>";
            // echo "department: ".$row["department"]."<br>";
            // echo "<img src='".$row["filename"]."'><br>";
        }
    } else {
        echo "no data found";
    }

}

?>