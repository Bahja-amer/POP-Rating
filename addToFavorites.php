<?php
session_start();

if (!isset($_SESSION['username']) || !isset($_POST['title']) || !isset($_POST['type'])) {
    header("Location: HomePage.php");
    exit();
}

$username = $_SESSION['username'];
$title = urldecode($_POST['title']);
$type = $_POST['type']; // 'movie' or 'tv'
$link = $_POST['link'];

$file = 'favorites.json';

// Load or create data
$data = file_exists($file) ? json_decode(file_get_contents($file), true) : [];

// Ensure user array exists
if (!isset($data[$username])) {
    $data[$username] = [];
}

// Check if already added
$exists = false;
foreach ($data[$username] as $fav) {
    if ($fav['title'] === $title && $fav['type'] === $type) {
        $exists = true;
        break;
    }
}

// Add if new
if (!$exists) {
    $data[$username][] = [
        'title' => $title,
        'type' => $type
    ];
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
}

header("Location: $link");
exit();
?>
