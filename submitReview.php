<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $score = $_POST['score'];
    $content = $_POST['content'];
    $authorName = $_SESSION['username'] ?? 'Anonymous';

    // New review structure
    $newReview = [
        'title' => $title,
        'authorName' => $authorName,
        'score' => $score,
        'content' => $content
    ];

    // Load existing reviews
    $filePath = 'reviews.json';
    $reviewsData = file_exists($filePath) ? json_decode(file_get_contents($filePath), true) : ['reviews' => []];

    // Add new review at the BEGINNING
    array_unshift($reviewsData['reviews'], $newReview);

    // Save back to file
    file_put_contents($filePath, json_encode($reviewsData, JSON_PRETTY_PRINT));

    // Redirect to the review page (movie or tv)
    $redirectTarget = (isset($_POST['isTV']) && $_POST['isTV'] === '1') ? 'tvshowReviewPage.php' : 'reviewPage.php';
    header("Location: {$redirectTarget}?title=" . urlencode($title));
    exit();
}
?>

