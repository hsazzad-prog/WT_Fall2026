<?php
class mydb
{
    function openConn()
    {
        return new mysqli("localhost", "root", "", "wtb");
    }
    function insertUser(
        $conn,
        $table,
        $name,
        $email,
        $password,
        $phone,
        $gender,
        $department,
        $filename
    ) {
        $sql = "INSERT INTO $table (name,email,password,phone,gender,
    department,filename) VALUES ('$name','$email','$password','$phone',
    '$gender','$department','$filename')";
        return $conn->query($sql);
    }

    public function checkLogin($conn, $table, $email, $password)
    {

        $sql = "SELECT * FROM $table WHERE email='$email'";

        $result = $conn->query($sql);

        if ($result && $result->num_rows == 1) {
            $row = $result->fetch_assoc();

            if (password_verify($password, $row["password"])) {
                return true;
            }
        }

        return false;
    }

    function getUserByEmail($conn, $table, $email)
    {
        $sql = "SELECT * FROM $table WHERE email='$email'";
        return $conn->query($sql);
    }
    function updateUserByID($conn, $table, $name, $email, $phone, $gender, $department, $filename, $id)
    {
        $sql = "UPDATE $table SET name='$name', email='$email', phone='$phone',
    gender='$gender', department='$department', filename='$filename' WHERE id='$id'";
        return $conn->query($sql);
    }

    function searchUserByName($conn, $table, $name)
    {
        $sql = "SELECT * FROM $table WHERE name='$name'";
        return $conn->query($sql);
    }

    function closeConn($conn)
    {
        $conn->close();
    }


}

?>