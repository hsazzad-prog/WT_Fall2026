<?php include "../control/registration_control.php" ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration Form</title>
</head>
<body>

    <h1>Student Registration Form</h1>

    <form action="" method="post" enctype="multipart/form-data" novalidate>

        <fieldset>
            <legend>Personal Information</legend>

            <label for="name">Full Name:</label>
            <input type="text" id="name" name="name">
            <span><?php echo $nameError; ?></span>
            <br><br>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email">
            <span><?php echo $emailError; ?></span>
            <br><br>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password">
            <span><?php echo $passwordError; ?></span>
            <br><br>

            <label for="phone">Phone Number:</label>
            <input type="tel" id="phone" name="phone">
            <span><?php echo $phoneError; ?></span>
            <br><br>

            <label>Gender:</label>
<span><?php echo $genderError; ?></span>
            <input type="radio" id="male" name="gender" value="Male">
            <label for="male">Male</label>

            <input type="radio" id="female" name="gender" value="Female">
            <label for="female">Female</label>

            <input type="radio" id="other" name="gender" value="Other">
            <label for="other">Other</label>
            <br><br>

       
            <legend>Academic Information</legend>

            <label for="department">Department:</label>
            <select id="department" name="department">
                <option value="">Select Department</option>
                <option value="CSE">Computer Science</option>
                <option value="EEE">Electrical Engineering</option>
                <option value="BBA">Business Administration</option>
                <option value="English">English</option>
            </select>
            <span><?php echo $deptError; ?></span>
            <br><br>


          <label for="photo">Upload Photo:</label>
<input type="file" id="photo" name="myfile">
 <span><?php echo $fileError; ?></span>

        </fieldset>


        
        <input type="submit" name="submit" value="Register">
        <input type="reset" value="Clear Form">

    </form>

</body>
</html>