<?php
include "../control/viewaccount_control.php";
?>

<html>

<body>
    <form action="" method="post" enctype="multipart/form-data" novalidate>

        <fieldset>
            <legend>Personal Information</legend>

            <label for="name">Full Name:</label>
            <input type="text" id="name" name="name" value="<?php echo $name; ?>">

            <br><br>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?php echo $email; ?>">

            <br><br>


            <label for="phone">Phone Number:</label>
            <input type="tel" id="phone" name="phone" value="<?php echo $phone; ?>">

            <br><br>

            <label>Gender:</label>

            <input type="radio" id="male" name="gender" value="Male" <?php if ($gender == "Male") {
                echo "checked";
            } ?>>
            <label for="male">Male</label>

            <input type="radio" id="female" name="gender" value="Female" <?php if ($gender == "Female") {
                echo "checked";
            } ?>>
            <label for="female">Female</label>

            <input type="radio" id="other" name="gender" value="Other" <?php if ($gender == "Other") {
                echo "checked";
            } ?>>
            <label for="other">Other</label>
            <br><br>


            <legend>Academic Information</legend>

            <label for="department">Department:</label>
            <select id="department" name="department">
                <option value="">Select Department</option>
                <option value="CSE" <?php if ($department == "CSE") {
                    echo "selected";
                } ?>>Computer Science</option>
                <option value="EEE" <?php if ($department == "EEE") {
                    echo "selected";
                } ?>>Electrical Engineering</option>
                <option value="BBA" <?php if ($department == "BBA") {
                    echo "selected";
                } ?>>Business Administration</option>
                <option value="English" <?php if ($department == "English") {
                    echo "selected";
                } ?>>English</option>
            </select>

            <br><br>


            <label for="photo">Upload Photo:</label>
            <input type="file" id="photo" name="myfile">
            <img src='<?php echo $filename; ?>' width="50px">

        </fieldset>



        <input type="submit" name="update" value="Update">
        <input type="reset" value="Clear Form">

    </form>




</body>

</html>