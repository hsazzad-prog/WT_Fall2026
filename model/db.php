<?php
class mydb{
function openConn()
{
    return new mysqli("localhost","root","","wti");
}
function insertUser($conn,$table,$name,$email,$password,$phone,
    $gender,$department,$filename)
{
    $sql="INSERT INTO $table (name,email,password,phone,gender,
    department,filename) VALUES ('$name','$email','$password','$phone',
    '$gender','$department','$filename')";
    return $conn->query($sql);
}

public function checkLogin($conn, $table, $email, $password)
{
   
    $sql = "SELECT * FROM $table WHERE email='$email'";

    $result = $conn->query($sql);

    if ($result && $result->num_rows == 1)
    {
        $row = $result->fetch_assoc();

        if (password_verify($password, $row["password"]))
        {
            return true;
        }
    }

    return false;
}



function closeConn($conn){
    $conn->close();
}


}

?>