<?php
session_start();

if (!isset($_SESSION['username']) || !isset($_POST['title']) || !isset($_POST['type'])) {
    header("Location: HomePage.php");
    exit();
}

$username = $_SESSION['username'];
$title = $_POST['title'];
$type = $_POST['type'];

$file = 'favorites.json';
$data = json_decode(file_get_contents($file), true);

// If user has favorites, filter them
if (isset($data[$username])) {
    $data[$username] = array_filter($data[$username], function($fav) use ($title, $type) {
        return !($fav['title'] === $title && $fav['type'] === $type);
    });
        
        // Reindex array
        $data[$username] = array_values($data[$username]);
        
        // Save back
        file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
}

header("Location: favorites.php");
exit();
