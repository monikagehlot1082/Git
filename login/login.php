<?php
$servername = "localhost"; // keep localhost here
$username   = "root";      // default user in XAMPP
$password   = "";          // default password is empty
$dbname     = "userdb";    // your database name

// If your MySQL is running on port 3307, add it like this:
$port = 3307;

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname, $port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user = $_POST['username'];
$pass = md5($_POST['password']); // simple demo, consider using password_hash in real projects

$sql = "SELECT * FROM users WHERE username='$user' AND password='$pass'";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    echo "Login Successful! Welcome, " . htmlspecialchars($user);
} else {
    echo "Invalid username or password!";
}

$conn->close();
?>
