<?php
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

    if (!isset($_FILES["myfile"]) ||
        $_FILES["myfile"]["error"] == UPLOAD_ERR_NO_FILE) {

        $fileError = "Please upload a photo.";
        $hasError=1;

    } elseif ($_FILES["myfile"]["error"] != UPLOAD_ERR_OK) {

        $fileError = "File upload failed.";
        $hasError=1;

    } else {

        $fileType = mime_content_type($_FILES["myfile"]["tmp_name"]);

        if ($fileType != "image/jpeg" && $fileType != "image/png") {
            $fileError = "Only JPG, JPEG and PNG files are allowed.";
            $hasError=1;
        }

        if ($_FILES["myfile"]["size"] > 2 * 1024 * 1024) {
            $fileError = "File size must not exceed 2 MB.";
            $hasError=1;
        }
    }

    if (empty($hasError)) {

      header("Location: ../view/submit.php");
    } 
}
?>