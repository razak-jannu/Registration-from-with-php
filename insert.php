<?php
$servername="localhost";
$username="root";
$password="";
$db_name="registration_data";
$conn=mysqli_connect($servername,$username,$password,$db_name);
if(!$conn){
    die(mysqli_connect_error());
}
else{
    echo "connection was successful<br>";
}
//  Creating db
// $db_name="create database registration_data";
// mysqli_query($conn,$db_name);
// echo "<br>db created successfully...";

// Creating table
// $sql="CREATE TABLE studentdata (
//     sno INT NOT NULL AUTO_INCREMENT,
//     name VARCHAR(100) NOT NULL,
//     email VARCHAR(100) NOT NULL,
//     phone VARCHAR(10) NOT NULL,
//     hallticket VARCHAR(15) NOT NULL,
//     dob DATE NOT NULL,
//     registerDate DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
//     PRIMARY KEY (sno)
// )";
// $result = mysqli_query($conn, $sql);

// if ($result) {
//     echo "Table created successfully.";
// } else {
//     echo "Error: " . mysqli_error($conn);
// }

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $hallticket = $_POST["hallticket"];
    $phone = $_POST["phone"];
    $dob = $_POST["dob"];
}
$sql="insert into studentdata(name,email,hallticket,phone,dob) values ('$name','$email','$hallticket','$phone','$dob')";
$result = mysqli_query($conn, $sql);

if ($result) {
    header("Location: success.php");
    exit();
}