<?php
session_start();

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

// Load user data
$users = file_exists("users.json") ? json_decode(file_get_contents("users.json"), true) : [];

// Validate login
if (isset($users[$username]) && trim($users[$username]['password']) === $password) {
    $_SESSION['username'] = $username;
    header("Location: HomePage.php");
    exit();
} else {
    echo "<h1 style='color: darkred;'>Login Failed.</h1>";
    echo "<p><strong>Invalid username or password.</strong></p>";
    echo '<p><a href="Main.php" style="color: purple; font-weight: bold;">Try Again</a></p>';
}
?>
