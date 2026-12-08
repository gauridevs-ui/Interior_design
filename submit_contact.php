<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "interior_design_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$first = $_POST['first_name'];
$last  = $_POST['last_name'];
$email = $_POST['email'];
$message = $_POST['message'];

$full_name = $first . " " . $last;

$sql = "INSERT INTO contact_form (name, email, phone, message)
        VALUES ('$full_name', '$email', '', '$message')";

if ($conn->query($sql) === TRUE) {
    echo "Message Sent Successfully!";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>