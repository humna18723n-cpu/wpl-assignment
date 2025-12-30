<?php
$conn = mysqli_connect("localhost", "root", "", "socialmedia");
$platform = $_POST['platform'];
$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];
$sql = "INSERT INTO users (platform, username, email, password)
VALUES ('$platform', '$username', '$email', '$password')";

mysqli_query($conn, $sql);

echo "Data Inserted Successfully";
?>
