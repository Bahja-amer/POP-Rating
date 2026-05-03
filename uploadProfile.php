<?php
session_start();
$username = $_SESSION['username'] ?? '';
if (!$username) {
    header("Location: Main.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['profile'])) {
    $ext = pathinfo($_FILES['profile']['name'], PATHINFO_EXTENSION);
    $target = "uploads/{$username}." . $ext;
    move_uploaded_file($_FILES['profile']['tmp_name'], $target);
    
    // update JSON
    $users = json_decode(file_get_contents("users.json"), true);
    if (isset($users[$username])) {
        $users[$username]['profilePic'] = $target;
        file_put_contents("users.json", json_encode($users, JSON_PRETTY_PRINT));
    }
    
    header("Location: HomePage.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Upload Profile Picture</title>
</head>
<body style="font-family: Arial, sans-serif; padding: 50px; text-align: center; background-color: #f9f9f9;">
  <h2>Upload Profile Picture 📸</h2>
  <form method="post" enctype="multipart/form-data" style="margin-top: 20px;">
    <input type="file" name="profile" accept="image/*" required><br><br>
    <button type="submit" style="padding: 10px 20px; background: #1e1e1e; color: white; border: none; border-radius: 6px;">Upload</button>
  </form>
  <br>
  <a href="HomePage.php" style="color: #007bff; text-decoration: underline;">⬅️ Back to Home</a>
</body>
</html>
