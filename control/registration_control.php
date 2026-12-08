<?php
include "../model/db.php";

$nameError=$passwordError=$emailError=$phoneError=$genderError=
$deptError=$fileError=$hasError="";
if (isset($_POST["submit"])) {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $phone = trim($_POST["phone"] ?? "");
    $gender = $_POST["gender"] ?? "";
    $department = $_POST["department"] ?? "";

    $errors = array();

    if (empty($name)) {
        $nameError = "Full name is required.";
        $hasError=1;
    } elseif (!preg_match("/^[a-zA-Z ]+$/", $name)) {
       $nameError = "Name must contain only letters and spaces.";
       $hasError=1;
    }

    if (empty($email)) {
        $emailError = "Email is required.";
        $hasError=1;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Invalid email format.";
        $hasError=1;
    }

    if (empty($password)) {
        $passwordError = "Password is required.";
        $hasError=1;
    } elseif (strlen($password) < 8) {
        $passwordError = "Password must contain at least 8 characters.";
        $hasError=1;
    }

    if (empty($phone)) {
        $phoneError = "Phone number is required.";
        $hasError=1;
    } elseif (!preg_match("/^\+1 \([0-9]{3}\) [0-9]{3}-[0-9]{4}$/", $phone)) {
        $phoneError = "Phone number must contain exactly 11 digits.";
        $hasError=1;
    }

    if (empty($gender)) {
        $genderError = "Please select your gender.";
        $hasError=1;
    } elseif (!in_array($gender, ["Male", "Female", "Other"], true)) {
        $genderError = "Invalid gender selection.";
        $hasError=1;
    }

    if (empty($department)) {
        $deptError = "Please select your department.";
        $hasError=1;
    } elseif (!in_array($department, ["CSE", "EEE", "BBA", "English"], true)) {
        $deptError = "Invalid department selection.";
        $hasError=1;
    }
 if(empty($_FILES["myfile"]["name"]))
        {
            $fileError="please enter a file";
            $hasError=1; 
        }
        else
            {
                 $filename="../uploads/".time().$_FILES["myfile"]["name"];
                if(move_uploaded_file($_FILES["myfile"]["tmp_name"],
                $filename))
                {
                   
                    echo "file uploaded";
                }
            }

    if (empty($hasError)) {

    $mydb = new mydb();
    $connobj= $mydb->openConn();
   if( $mydb->insertUser($connobj, "user", $_POST["name"],$_POST["email"],password_hash($password, CRYPT_SHA256),
    $phone, $gender, $department, $filename))
    {
        $mydb->closeConn($connobj);
header("Location: ../view/submit.php");
    }
    else{
       echo $connobj->error;
    }

      
    } 
}
?>