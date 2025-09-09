<?php
$servername = "localhost:8080";
$username = "root";  // change if needed
$password = "";      // change if needed
$dbname = "userdb";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user = $_POST['username'];
$pass = md5($_POST['password']);

$sql = "SELECT * FROM users WHERE username='$user' AND password='$pass'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "Login Successful! Welcome, " . $user;
} else {
    echo "Invalid username or password!";
}

$conn->close();
?>
